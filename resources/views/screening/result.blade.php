@extends('layouts.app')

@section('title', 'Hasil Klasifikasi Risiko Kehamilan')

@section('content')
    <div class="relative min-h-[calc(100vh-4rem)] bg-gradient-to-b from-[#FFF5F8] via-[#FCF7F9] to-[#FCEBF1] md:bg-[#FCF7F9] pb-10">
        {{-- Full-width background on tablet/desktop (waves and mother illustration) --}}
        <div class="hidden md:block pointer-events-none absolute inset-0 bg-no-repeat bg-top bg-[length:100%_auto]"
             style="background-image: url('{{ asset('images/hero-bg.jpg') }}');"
             aria-hidden="true"></div>

    <section class="relative z-10 mx-auto max-w-3xl px-4 sm:px-6 py-8 sm:py-10">
        <header class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1E293B]">
                    Hasil Klasifikasi <span class="text-[#BE3E72]">Risiko Kehamilan</span>
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Ringkasan skrining awal berdasarkan 11 parameter kesehatan ibu hamil.
                </p>
            </div>
            @if ($inputs && $output)
                <a href="{{ route('screening.index') }}"
                   class="min-h-[44px] inline-flex items-center justify-center rounded-xl bg-[#BE3E72] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#A63261] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#BE3E72] transition-colors shrink-0">
                    Lakukan Skrining Baru
                </a>
            @endif
        </header>

        @if (! $inputs || ! $output)
            <div class="rounded-2xl border border-rose-200/80 bg-white p-8 text-center">
                <h2 class="text-lg font-bold text-[#1E293B]">Belum ada data skrining yang diproses</h2>
                <p class="mt-2 text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                    Silakan isi 11 parameter kesehatan ibu hamil pada halaman formulir terlebih dahulu untuk melihat hasil klasifikasi risiko.
                </p>
                <div class="mt-6">
                    <a href="{{ route('screening.index') }}"
                       class="min-h-[44px] inline-flex items-center justify-center rounded-xl bg-[#BE3E72] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#A63261] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#BE3E72] transition-colors">
                        Isi Formulir Skrining
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-6">
                @if (($output['status'] ?? '') === 'ok')
                    @php
                        $riskLevel = $output['risk_level'] ?? '';
                        $isHighRisk = strtolower($riskLevel) === 'high risk';
                        $probabilities = $output['probabilities'] ?? null;
                    @endphp

                    <div class="rounded-2xl border {{ $isHighRisk ? 'border-[#F5C6D8] bg-white' : 'border-rose-200/80 bg-white' }} p-6 sm:p-8 shadow-sm shadow-rose-950/5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                                    Hasil Prediksi Model
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-3">
                                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1E293B]">
                                        {{ $riskLevel }}
                                    </h2>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1 text-xs font-bold {{ $isHighRisk ? 'bg-[#FDF2F6] text-[#9F1239] border border-[#F5C6D8]' : 'bg-[#F0FDFA] text-[#115E59] border border-[#99F6E4]' }}">
                                        @if ($isHighRisk)
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                                <line x1="12" y1="9" x2="12" y2="13"/>
                                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                                            </svg>
                                            Risiko Tinggi
                                        @else
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                                <polyline points="22 4 12 14.01 9 11.01"/>
                                            </svg>
                                            Risiko Rendah
                                        @endif
                                    </span>
                                </div>
                                <p class="mt-3 text-sm text-slate-700 leading-relaxed max-w-2xl">
                                    @if ($isHighRisk)
                                        Model mengklasifikasikan data ini ke dalam kategori risiko tinggi. Segera konsultasikan hasil pemeriksaan dengan dokter kandungan atau bidan.
                                    @else
                                        Model mengklasifikasikan data ini ke dalam kategori risiko rendah. Tetap lakukan pemeriksaan kehamilan rutin sesuai jadwal tenaga kesehatan.
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if (is_array($probabilities) && count($probabilities) > 0)
                            <div class="mt-6 pt-6 border-t border-rose-100">
                                <h3 class="text-sm font-bold text-[#1E293B] mb-3">Probabilitas Prediksi</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($probabilities as $className => $percent)
                                        @php
                                            $barIsHigh = strtolower($className) === 'high risk';
                                        @endphp
                                        <div class="rounded-xl border border-rose-100 bg-[#FCF7F9] p-4">
                                            <div class="flex items-center justify-between text-sm font-semibold text-[#1E293B]">
                                                <span>{{ $className }}</span>
                                                <span>{{ number_format((float) $percent, 2) }}%</span>
                                            </div>
                                            <div class="mt-2 h-2 w-full rounded-full bg-rose-100 overflow-hidden"
                                                 role="progressbar"
                                                 aria-valuenow="{{ $percent }}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"
                                                 aria-label="Probabilitas {{ $className }}">
                                                <div class="h-full rounded-full {{ $barIsHigh ? 'bg-[#BE3E72]' : 'bg-[#0F766E]' }}"
                                                     style="width: {{ min(100, max(0, (float) $percent)) }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p class="mt-6 pt-4 border-t border-rose-100 text-xs text-slate-600 leading-relaxed">
                            Catatan: Hasil ini merupakan skrining awal, bukan diagnosis medis. Selalu konsultasikan kondisi kehamilan Anda dengan dokter atau tenaga medis profesional.
                        </p>
                    </div>
                @else
                    <div role="alert" class="rounded-2xl border border-[#F5C6D8] bg-[#FDF2F6] p-6 sm:p-8 text-[#1E293B]">
                        <div class="flex items-start gap-3.5">
                            <svg class="h-6 w-6 shrink-0 text-[#9F1239] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <div>
                                <h2 class="text-lg font-bold text-[#9F1239]">Model Prediksi Belum Siap</h2>
                                <p class="mt-1.5 text-sm text-slate-700 leading-relaxed">
                                    {{ $output['message'] ?? 'Prediksi tidak dapat dijalankan karena model Machine Learning belum tersedia.' }}
                                </p>
                                <p class="mt-3 text-xs text-slate-600 leading-relaxed">
                                    Hasil ini merupakan skrining awal, bukan diagnosis medis. Pastikan layanan prediksi aktif lalu ulangi pemeriksaan.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </section>
    </div>
@endsection
