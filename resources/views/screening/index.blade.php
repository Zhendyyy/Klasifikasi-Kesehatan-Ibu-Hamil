@extends('layouts.app')

@section('title', 'Formulir Data Kesehatan Ibu Hamil')

@section('content')
    <div class="relative min-h-[calc(100vh-4rem)] bg-gradient-to-b from-[#FFF5F8] via-[#FCF7F9] to-[#FCEBF1] md:bg-[#FCF7F9] pb-10">
        {{-- Full-width background on tablet/desktop (waves and mother illustration) --}}
        <div class="hidden md:block pointer-events-none absolute inset-0 bg-no-repeat bg-top bg-[length:100%_auto]"
             style="background-image: url('{{ asset('images/hero-bg.jpg') }}');"
             aria-hidden="true"></div>

        {{-- Page header --}}
        <div class="relative z-10 pt-4 pb-2 md:pt-6 md:pb-5 px-4 text-center">
            <div class="inline-block max-w-2xl px-4 py-2">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-[#1E293B]">
                    Formulir Data Kesehatan <span class="text-[#BE3E72]">Ibu Hamil</span>
                </h1>
                <p class="mt-1.5 text-xs sm:text-sm text-slate-700 max-w-lg mx-auto leading-relaxed">
                    Masukkan data kesehatan ibu hamil sesuai kondisi sebenarnya untuk mendapatkan hasil klasifikasi tingkat risiko.
                </p>
            </div>
        </div>

        <section class="relative z-10 pt-1 md:pt-2 mx-auto max-w-4xl px-4 sm:px-6">
        <div class="rounded-2xl bg-white border border-rose-100 shadow-lg shadow-rose-950/5 p-4 sm:p-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-200">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FDF2F6] border border-[#F5C6D8] text-[#BE3E72]" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="1"/>
                        <path d="M9 12h6"/>
                        <path d="M9 16h4"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#1E293B]">Data Kesehatan Ibu Hamil</h2>
                    <p class="text-xs text-slate-600">Lengkapi 11 parameter pemeriksaan berikut. Pilihan biner: <strong>1 = Ya</strong>, <strong>0 = Tidak</strong>.</p>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-red-900">
                    <div class="flex items-start gap-3">
                        <svg class="h-5 w-5 shrink-0 text-red-700 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4"/>
                            <path d="M12 16h.01"/>
                        </svg>
                        <div>
                            <h3 class="text-sm font-bold">Periksa kembali data yang dimasukkan</h3>
                            <ul class="mt-1.5 list-disc list-inside text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @php
                $leftNumericFields = [
                    ['name' => 'age', 'label' => 'Age', 'desc' => 'Masukkan usia ibu dalam satuan tahun.', 'placeholder' => 'Masukkan usia', 'unit' => 'tahun', 'step' => '1', 'min' => '10', 'max' => '65', 'icon' => 'user'],
                    ['name' => 'systolic_bp', 'label' => 'Systolic BP', 'desc' => 'Masukkan tekanan darah sistolik dalam mmHg.', 'placeholder' => 'Contoh: 120', 'unit' => 'mmHg', 'step' => '1', 'min' => '50', 'max' => '250', 'icon' => 'heart'],
                    ['name' => 'diastolic_bp', 'label' => 'Diastolic', 'desc' => 'Masukkan tekanan darah diastolik dalam mmHg.', 'placeholder' => 'Contoh: 80', 'unit' => 'mmHg', 'step' => '1', 'min' => '30', 'max' => '160', 'icon' => 'pulse'],
                    ['name' => 'bs', 'label' => 'BS', 'desc' => 'Masukkan nilai kadar gula darah sesuai satuan dataset.', 'placeholder' => 'Contoh: 7.5', 'unit' => 'kadar', 'step' => '0.1', 'min' => '1', 'max' => '600', 'icon' => 'drop'],
                    ['name' => 'body_temp', 'label' => 'Body Temp', 'desc' => 'Masukkan suhu tubuh dalam Fahrenheit (°F).', 'placeholder' => 'Contoh: 98.6', 'unit' => '°F', 'step' => '0.1', 'min' => '90', 'max' => '110', 'icon' => 'temp'],
                ];

                $rightBinaryFields = [
                    ['name' => 'previous_complications', 'label' => 'Previous Complications', 'desc' => 'Pilih Ya jika memiliki riwayat komplikasi kehamilan.', 'icon' => 'shield'],
                    ['name' => 'preexisting_diabetes', 'label' => 'Preexisting Diabetes', 'desc' => 'Pilih Ya jika memiliki diabetes sebelum kehamilan.', 'icon' => 'drop'],
                    ['name' => 'gestational_diabetes', 'label' => 'Gestational Diabetes', 'desc' => 'Pilih Ya jika ibu mengalami diabetes gestasional.', 'icon' => 'calendar'],
                    ['name' => 'mental_health', 'label' => 'Mental Health', 'desc' => 'Pilih Ya jika memiliki riwayat gangguan kesehatan mental.', 'icon' => 'mind'],
                ];

                $bottomRightFields = [
                    ['name' => 'heart_rate', 'label' => 'Heart Rate', 'desc' => 'Detak jantung per menit (BPM).', 'placeholder' => 'Contoh: 72', 'unit' => 'BPM', 'step' => '1', 'min' => '30', 'max' => '220', 'icon' => 'heart'],
                    ['name' => 'bmi', 'label' => 'BMI', 'desc' => 'Indeks massa tubuh ibu.', 'placeholder' => 'Contoh: 24.5', 'unit' => 'kg/m²', 'step' => '0.1', 'min' => '10', 'max' => '70', 'icon' => 'scale'],
                ];
            @endphp

            <form id="screening-form" action="{{ route('screening.predict') }}" method="POST" class="mt-4" novalidate>
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-2.5">
                    @foreach ($leftNumericFields as $index => $field)
                        {{-- Left cell: numeric field --}}
                        @php
                            $fieldName = $field['name'];
                            $hasError = $errors->has($fieldName);
                        @endphp
                        <div class="flex flex-col justify-between">
                            <div>
                                <label for="{{ $fieldName }}" class="block text-xs font-bold text-[#1E293B]">
                                    {{ $field['label'] }}
                                </label>
                                <p class="text-[11px] text-slate-600 mb-1 leading-tight">{{ $field['desc'] }}</p>
                            </div>
                            <div>
                                <div class="flex h-9 items-stretch rounded-lg border {{ $hasError ? 'border-red-500 ring-1 ring-red-500' : 'border-[#8892A2] focus-within:border-[#BE3E72] focus-within:ring-2 focus-within:ring-[#BE3E72]/20' }} bg-white overflow-hidden transition-colors">
                                    <span class="inline-flex w-9 shrink-0 items-center justify-center bg-[#FDF2F6] border-r border-slate-200 text-[#BE3E72]" aria-hidden="true">
                                        @if ($field['icon'] === 'user')
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        @elseif ($field['icon'] === 'heart')
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-6.5-4.35-9-8.5C1 9.2 2.9 5 7 5c2.1 0 3.7 1.1 5 2.7C13.3 6.1 14.9 5 17 5c4.1 0 6 4.2 4 7.5-2.5 4.15-9 8.5-9 8.5z"/></svg>
                                        @elseif ($field['icon'] === 'pulse')
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                        @elseif ($field['icon'] === 'drop')
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                        @else
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>
                                        @endif
                                    </span>
                                    <input
                                        type="number"
                                        id="{{ $fieldName }}"
                                        name="{{ $fieldName }}"
                                        value="{{ old($fieldName) }}"
                                        step="{{ $field['step'] }}"
                                        min="{{ $field['min'] }}"
                                        max="{{ $field['max'] }}"
                                        placeholder="{{ $field['placeholder'] }}"
                                        required
                                        @if ($hasError) aria-invalid="true" aria-describedby="{{ $fieldName }}-error" @endif
                                        class="w-full min-w-0 bg-white px-2.5 text-xs text-[#1E293B] placeholder:text-slate-500 focus:outline-none"
                                    >
                                    <span class="inline-flex min-w-[60px] shrink-0 items-center justify-center bg-slate-50 border-l border-slate-200 px-2 text-[11px] font-semibold text-slate-700">
                                        {{ $field['unit'] }}
                                    </span>
                                </div>
                                @if ($hasError)
                                    <p id="{{ $fieldName }}-error" class="mt-1 text-xs font-medium text-red-700">{{ $errors->first($fieldName) }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Right cell: binary field (rows 1-4) or Heart Rate + BMI (row 5) --}}
                        @if ($index < count($rightBinaryFields))
                            @php
                                $rightField = $rightBinaryFields[$index];
                                $rightName = $rightField['name'];
                                $selected = old($rightName);
                                $rightError = $errors->has($rightName);
                            @endphp
                            <fieldset class="flex flex-col justify-between">
                                <div>
                                    <legend class="block text-xs font-bold text-[#1E293B]">
                                        {{ $rightField['label'] }}
                                    </legend>
                                    <p class="text-[11px] text-slate-600 mb-1 leading-tight">{{ $rightField['desc'] }}</p>
                                </div>
                                <div>
                                    <div class="flex h-9 items-stretch rounded-lg border {{ $rightError ? 'border-red-500 ring-1 ring-red-500' : 'border-[#8892A2]' }} bg-white overflow-hidden">
                                        <span class="inline-flex w-9 shrink-0 items-center justify-center bg-[#FDF2F6] border-r border-slate-200 text-[#BE3E72]" aria-hidden="true">
                                            @if ($rightField['icon'] === 'shield')
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                                            @elseif ($rightField['icon'] === 'drop')
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                            @elseif ($rightField['icon'] === 'calendar')
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                            @else
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                                            @endif
                                        </span>
                                        <div class="grid flex-1 grid-cols-2 divide-x divide-slate-200">
                                            <label for="{{ $rightName }}_1"
                                                   class="flex h-full cursor-pointer items-center justify-center gap-1.5 px-2 text-xs font-semibold text-slate-800 hover:bg-rose-50/60 has-[:checked]:bg-[#FDF2F6] has-[:checked]:text-[#BE3E72] has-[:checked]:font-bold has-[:checked]:ring-1 has-[:checked]:ring-inset has-[:checked]:ring-[#BE3E72] transition-colors">
                                                <input type="radio"
                                                       id="{{ $rightName }}_1"
                                                       name="{{ $rightName }}"
                                                       value="1"
                                                       {{ (string) $selected === '1' ? 'checked' : '' }}
                                                       required
                                                       class="h-3.5 w-3.5 accent-[#BE3E72]">
                                                <span>Ya (1)</span>
                                            </label>

                                            <label for="{{ $rightName }}_0"
                                                   class="flex h-full cursor-pointer items-center justify-center gap-1.5 px-2 text-xs font-semibold text-slate-800 hover:bg-rose-50/60 has-[:checked]:bg-[#FDF2F6] has-[:checked]:text-[#BE3E72] has-[:checked]:font-bold has-[:checked]:ring-1 has-[:checked]:ring-inset has-[:checked]:ring-[#BE3E72] transition-colors">
                                                <input type="radio"
                                                       id="{{ $rightName }}_0"
                                                       name="{{ $rightName }}"
                                                       value="0"
                                                       {{ (string) $selected === '0' ? 'checked' : '' }}
                                                       required
                                                       class="h-3.5 w-3.5 accent-[#BE3E72]">
                                                <span>Tidak (0)</span>
                                            </label>
                                        </div>
                                    </div>
                                    @if ($rightError)
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $errors->first($rightName) }}</p>
                                    @endif
                                </div>
                            </fieldset>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($bottomRightFields as $bottomField)
                                    @php
                                        $bottomName = $bottomField['name'];
                                        $bottomError = $errors->has($bottomName);
                                    @endphp
                                    <div class="flex flex-col justify-between">
                                        <div>
                                            <label for="{{ $bottomName }}" class="block text-xs font-bold text-[#1E293B]">
                                                {{ $bottomField['label'] }}
                                            </label>
                                            <p class="text-[11px] text-slate-600 mb-1 leading-tight">{{ $bottomField['desc'] }}</p>
                                        </div>
                                        <div>
                                            <div class="flex h-9 items-stretch rounded-lg border {{ $bottomError ? 'border-red-500 ring-1 ring-red-500' : 'border-[#8892A2] focus-within:border-[#BE3E72] focus-within:ring-2 focus-within:ring-[#BE3E72]/20' }} bg-white overflow-hidden transition-colors">
                                                <span class="inline-flex w-9 shrink-0 items-center justify-center bg-[#FDF2F6] border-r border-slate-200 text-[#BE3E72]" aria-hidden="true">
                                                    @if ($bottomField['icon'] === 'heart')
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-6.5-4.35-9-8.5C1 9.2 2.9 5 7 5c2.1 0 3.7 1.1 5 2.7C13.3 6.1 14.9 5 17 5c4.1 0 6 4.2 4 7.5-2.5 4.15-9 8.5-9 8.5z"/></svg>
                                                    @else
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M12 8v4"/><path d="M9.5 10h5"/></svg>
                                                    @endif
                                                </span>
                                                <input
                                                    type="number"
                                                    id="{{ $bottomName }}"
                                                    name="{{ $bottomName }}"
                                                    value="{{ old($bottomName) }}"
                                                    step="{{ $bottomField['step'] }}"
                                                    min="{{ $bottomField['min'] }}"
                                                    max="{{ $bottomField['max'] }}"
                                                    placeholder="{{ $bottomField['placeholder'] }}"
                                                    required
                                                    @if ($bottomError) aria-invalid="true" aria-describedby="{{ $bottomName }}-error" @endif
                                                    class="w-full min-w-0 bg-white px-2 text-xs text-[#1E293B] placeholder:text-slate-500 focus:outline-none"
                                                >
                                                <span class="inline-flex min-w-[48px] shrink-0 items-center justify-center bg-slate-50 border-l border-slate-200 px-1.5 text-[11px] font-semibold text-slate-700">
                                                    {{ $bottomField['unit'] }}
                                                </span>
                                            </div>
                                            @if ($bottomError)
                                                <p id="{{ $bottomName }}-error" class="mt-1 text-xs font-medium text-red-700">{{ $errors->first($bottomName) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-4 flex flex-col items-center">
                    <button type="submit"
                            id="submit-btn"
                            class="min-h-[44px] w-full sm:w-auto sm:min-w-[200px] inline-flex items-center justify-center gap-2 rounded-xl bg-[#BE3E72] px-6 py-2 text-sm font-bold text-white shadow-sm hover:bg-[#A63261] active:bg-[#8E2852] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#BE3E72] disabled:opacity-60 transition-colors">
                        <svg id="submit-icon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                        <span id="submit-label">Prediksi Risiko</span>
                    </button>
                </div>
            </form>
        </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('screening-form');
            var btn = document.getElementById('submit-btn');
            var label = document.getElementById('submit-label');
            if (!form || !btn || !label) return;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                label.textContent = 'Memproses Klasifikasi...';
            });
        })();
    </script>
@endpush
