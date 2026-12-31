@extends('layouts.app')

@section('title', 'Hasil Klasifikasi Risiko Kehamilan')

@section('content')
    <section class="relative overflow-hidden bg-[#FFF5F8] border-b border-rose-200/80 py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="max-w-2xl mx-auto text-center">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1E293B]">
                    Hasil Klasifikasi <span class="text-[#BE3E72]">Risiko Kehamilan</span>
                </h1>
                <p class="mt-1.5 text-sm text-slate-700">
                    Ringkasan hasil skrining awal berdasarkan 11 parameter kesehatan ibu hamil.
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 sm:px-6 my-8 space-y-5">
        @if (! $inputs || ! $output)
            <div class="rounded-2xl border border-rose-100 bg-white p-8 text-center">
                <h2 class="text-lg font-bold text-[#1E293B]">Belum ada data skrining yang diproses</h2>
                <p class="mt-2 text-sm text-slate-600 max-w-md mx-auto">
                    Silakan isi 11 parameter kesehatan ibu hamil pada halaman formulir terlebih dahulu untuk melihat hasil klasifikasi risiko.
                </p>
                <div class="mt-6">
                    <a href="{{ route('screening.index') }}"
                       class="min-h-[44px] inline-flex items-center justify-center rounded-xl bg-[#BE3E72] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#A63261] transition-colors">
                        Isi Formulir Skrining
                    </a>
                </div>
            </div>
        @else
            @if (($output['status'] ?? '') === 'ok')
                @php
                    $riskLevel = $output['risk_level'] ?? '';
                    $isHighRisk = strtolower($riskLevel) === 'high risk';
                    $probabilities = $output['probabilities'] ?? null;
                @endphp

                <div class="rounded-2xl border {{ $isHighRisk ? 'border-red-300 bg-red-50' : 'border-emerald-300 bg-emerald-50' }} p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $isHighRisk ? 'bg-red-100 text-red-800 border border-red-200' : 'bg-white text-emerald-700 border border-emerald-200' }}" aria-hidden="true">
                                @if ($isHighRisk)
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                        <line x1="12" y1="9" x2="12" y2="13"/>
                                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                @else
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                        <polyline points="22 4 12 14.01 9 11.01"/>
                                    </svg>
                                @endif
                            </span>
                            <div>
                                <p class="text-xs font-semibold {{ $isHighRisk ? 'text-red-800' : 'text-emerald-800' }}">
                                    Hasil Prediksi Model (RiskLevel)
                                </p>
                                <h2 class="mt-1 text-2xl sm:text-3xl font-bold {{ $isHighRisk ? 'text-red-900' : 'text-[#1E293B]' }}">
                                    {{ $riskLevel }}
                                    <span class="text-base font-semibold {{ $isHighRisk ? 'text-red-800' : 'text-emerald-800' }}">
                                        ({{ $isHighRisk ? 'Risiko Tinggi' : 'Risiko Rendah' }})
                                    </span>
                                </h2>
                                <p class="mt-2 text-sm {{ $isHighRisk ? 'text-red-900' : 'text-slate-700' }}">
                                    @if ($isHighRisk)
                                        Model mengklasifikasikan data ini ke dalam kategori risiko tinggi. Segera konsultasikan hasil pemeriksaan dengan dokter kandungan atau bidan.
                                    @else
                                        Model mengklasifikasikan data ini ke dalam kategori risiko rendah. Tetap lakukan pemeriksaan kehamilan rutin sesuai jadwal tenaga kesehatan.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if (is_array($probabilities) && count($probabilities) > 0)
                        <div class="mt-6 pt-6 border-t {{ $isHighRisk ? 'border-red-200' : 'border-emerald-200' }}">
                            <h3 class="text-sm font-bold text-[#1E293B] mb-3">Probabilitas Prediksi Setiap Kelas</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($probabilities as $className => $percent)
                                    @php
                                        $barIsHigh = strtolower($className) === 'high risk';
                                    @endphp
                                    <div class="rounded-xl bg-white border border-slate-200 p-4">
                                        <div class="flex items-center justify-between text-sm font-semibold text-[#1E293B]">
                                            <span>{{ $className }}</span>
                                            <span>{{ number_format((float) $percent, 2) }}%</span>
                                        </div>
                                        <div class="mt-2 h-2.5 w-full rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Probabilitas {{ $className }}">
                                            <div class="h-full rounded-full {{ $barIsHigh ? 'bg-red-700' : 'bg-emerald-700' }}" style="width: {{ min(100, max(0, (float) $percent)) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div role="alert" class="rounded-2xl border border-amber-300 bg-amber-50 p-6 sm:p-8 text-amber-950">
                    <div class="flex items-start gap-3.5">
                        <svg class="h-6 w-6 shrink-0 text-amber-800 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            <h2 class="text-lg font-bold">Model Prediksi Belum Siap</h2>
                            <p class="mt-1.5 text-sm leading-relaxed">
                                {{ $output['message'] ?? 'Prediksi tidak dapat dijalankan karena model Machine Learning belum tersedia.' }}
                            </p>
                            <p class="mt-2 text-xs text-amber-900">
                                Data input Anda tetap divalidasi dengan benar. Setelah model dilatih menggunakan dataset asli via <code class="font-mono bg-amber-100 px-1.5 py-0.5 rounded">ml/train.py</code>, prediksi akan muncul di halaman ini secara otomatis.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="rounded-2xl border border-rose-100 bg-white p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#1E293B]">Data Input yang Digunakan</h2>
                <p class="mt-1 text-sm text-slate-600">Berikut 11 parameter yang dikirimkan untuk proses klasifikasi.</p>

                @php
                    $displayRows = [
                        ['label' => 'Usia Ibu Hamil (Age)', 'value' => $inputs['age'] . ' tahun'],
                        ['label' => 'Tekanan Darah Sistolik (SystolicBP)', 'value' => $inputs['systolic_bp'] . ' mmHg'],
                        ['label' => 'Tekanan Darah Diastolik (DiastolicBP)', 'value' => $inputs['diastolic_bp'] . ' mmHg'],
                        ['label' => 'Kadar Gula Darah (BS)', 'value' => $inputs['bs']],
                        ['label' => 'Suhu Tubuh (BodyTemp)', 'value' => $inputs['body_temp'] . ' °F'],
                        ['label' => 'Indeks Massa Tubuh (BMI)', 'value' => $inputs['bmi'] . ' kg/m²'],
                        ['label' => 'Detak Jantung (HeartRate)', 'value' => $inputs['heart_rate'] . ' bpm'],
                        ['label' => 'Riwayat Komplikasi Sebelumnya', 'value' => (int) $inputs['previous_complications'] === 1 ? 'Ya (1)' : 'Tidak (0)'],
                        ['label' => 'Diabetes Sebelum Kehamilan', 'value' => (int) $inputs['preexisting_diabetes'] === 1 ? 'Ya (1)' : 'Tidak (0)'],
                        ['label' => 'Diabetes Gestasional', 'value' => (int) $inputs['gestational_diabetes'] === 1 ? 'Ya (1)' : 'Tidak (0)'],
                        ['label' => 'Riwayat Gangguan Kesehatan Mental', 'value' => (int) $inputs['mental_health'] === 1 ? 'Ya (1)' : 'Tidak (0)'],
                    ];
                @endphp

                <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($displayRows as $row)
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-[#FCF7F9] px-4 py-3">
                            <dt class="text-sm text-slate-700">{{ $row['label'] }}</dt>
                            <dd class="text-sm font-bold text-[#1E293B] shrink-0">{{ $row['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="rounded-2xl border border-rose-100 bg-white p-5 sm:p-6">
                <h2 class="text-base font-bold text-[#1E293B]">Catatan Skrining Awal</h2>
                <p class="mt-1.5 text-sm text-slate-700 leading-relaxed">
                    Hasil ini merupakan skrining awal, bukan diagnosis medis. Selalu konsultasikan kondisi kehamilan Anda dengan dokter atau tenaga medis profesional.
                </p>
                <div class="mt-5">
                    <a href="{{ route('screening.index') }}"
                       class="min-h-[44px] inline-flex items-center justify-center rounded-xl bg-[#BE3E72] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#A63261] transition-colors">
                        Lakukan Skrining Baru
                    </a>
                </div>
            </div>
        @endif
    </section>
@endsection
