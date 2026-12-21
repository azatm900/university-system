@extends('layouts.app')

@section('title', 'تسجيل طالب جديد')
@section('page-title', 'تسجيل طالب جديد')
@section('page-subtitle', 'أكمل الخطوات الثلاث لتسجيل الطالب في النظام')

@section('content')
<div class="student-create-page">

    <style>
        .student-create-page {
            --sc-primary: #0d9488;
            --sc-primary-dark: #115e59;
            --sc-primary-deep: #134e4a;
            --sc-soft: color-mix(in srgb, var(--sc-primary) 9%, var(--surface));
            color: var(--text);
            max-width: 1050px;
            margin-inline: auto;
        }

        .student-create-page .sc-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 3px 12px rgb(15 23 42 / 3%);
        }

        .student-create-page .sc-muted {
            color: var(--text-muted);
        }

        .student-create-page .sc-heading {
            color: var(--text);
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .student-create-page .sc-field label {
            display: block;
            color: var(--text);
            font-size: .875rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .student-create-page .sc-field input,
        .student-create-page .sc-field select,
        .student-create-page .sc-field textarea {
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: .875rem;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .student-create-page .sc-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .student-create-page .sc-field input::placeholder,
        .student-create-page .sc-field textarea::placeholder {
            color: var(--text-muted);
            opacity: .75;
        }

        .student-create-page .sc-field input:focus,
        .student-create-page .sc-field select:focus,
        .student-create-page .sc-field textarea:focus {
            outline: none;
            border-color: var(--sc-primary);
            box-shadow: 0 0 0 3px rgb(13 148 136 / 13%);
        }

        .student-create-page .sc-field select option {
            color: var(--text);
            background: var(--surface);
        }

        .student-create-page .sc-field .sc-error {
            display: block;
            color: #e11d48;
            font-size: .75rem;
            margin-top: 6px;
        }

        .student-create-page .sc-required {
            color: #e11d48;
        }

        .student-create-page .sc-stepper {
            display: flex;
            align-items: flex-start;
            width: 100%;
        }

        .student-create-page .sc-step {
            display: flex;
            flex: 1;
            align-items: center;
            min-width: 0;
        }

        .student-create-page .sc-step:last-child {
            flex: 0 0 auto;
        }

        .student-create-page .sc-step-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 75px;
            text-align: center;
        }

        .student-create-page .sc-step-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            font-size: .875rem;
            font-weight: 700;
            color: var(--text-muted);
            background: var(--surface-2);
            border: 1px solid var(--border);
            transition: .2s ease;
        }

        .student-create-page .sc-step-circle.is-active {
            color: #fff;
            background: var(--sc-primary);
            border-color: var(--sc-primary);
            box-shadow: 0 0 0 4px rgb(13 148 136 / 12%);
        }

        .student-create-page .sc-step-circle.is-complete {
            color: #fff;
            background: var(--sc-primary-dark);
            border-color: var(--sc-primary-dark);
        }

        .student-create-page .sc-step-label {
            margin-top: 9px;
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .student-create-page .sc-step-label.is-active {
            color: var(--sc-primary);
        }

        .student-create-page .sc-step-label.is-complete {
            color: var(--sc-primary-dark);
        }

        .student-create-page .sc-step-line {
            flex: 1;
            height: 2px;
            margin: 0 10px 24px;
            background: var(--border);
            transition: background .2s ease;
        }

        .student-create-page .sc-step-line.is-complete {
            background: var(--sc-primary);
        }

        .student-create-page .sc-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            color: var(--sc-primary-dark);
            background: var(--sc-soft);
        }

        .student-create-page .sc-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: .875rem;
            font-weight: 600;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .student-create-page .sc-button:active {
            transform: translateY(1px);
        }

        .student-create-page .sc-button-primary {
            color: #fff;
            background: var(--sc-primary);
            border: 1px solid var(--sc-primary);
        }

        .student-create-page .sc-button-primary:hover {
            background: var(--sc-primary-dark);
            border-color: var(--sc-primary-dark);
        }

        .student-create-page .sc-button-secondary {
            color: var(--text);
            background: var(--surface-2);
            border: 1px solid var(--border);
        }

        .student-create-page .sc-button-secondary:hover {
            border-color: var(--sc-primary);
            background: var(--sc-soft);
        }

        .student-create-page .sc-button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .student-create-page .sc-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border: 1px solid color-mix(in srgb, #d97706 35%, var(--border));
            border-radius: 12px;
            background: color-mix(in srgb, #f59e0b 9%, var(--surface));
        }

        .student-create-page .sc-notice-icon {
            flex-shrink: 0;
            color: #d97706;
        }

        .student-create-page .sc-footer {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 17px 24px;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
        }

        .student-create-page .hidden {
            display: none !important;
        }

        @media (max-width: 640px) {
            .student-create-page .sc-step-content {
                min-width: 58px;
            }

            .student-create-page .sc-step-circle {
                width: 36px;
                height: 36px;
                font-size: .8rem;
            }

            .student-create-page .sc-step-label {
                font-size: .65rem;
                white-space: normal;
                line-height: 1.5;
            }

            .student-create-page .sc-step-line {
                margin-inline: 5px;
                margin-bottom: 23px;
            }

            .student-create-page .sc-footer {
                padding: 14px;
            }

            .student-create-page .sc-button {
                padding-inline: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .student-create-page *,
            .student-create-page *::before,
            .student-create-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    {{-- Page header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="sc-heading text-2xl flex items-center gap-3">
                <span class="sc-section-icon">
                    <x-icon name="user-plus" class="w-5 h-5" />
                </span>
                تسجيل طالب جديد
            </h1>
            <p class="sc-muted text-sm mt-2">
                أدخل بيانات الطالب عبر الخطوات الثلاث لإتمام التسجيل.
            </p>
        </div>

        <a href="{{ route('registrar.students.index') }}"
           class="sc-button sc-button-secondary">
            <x-icon name="arrow-right" class="w-4 h-4" />
            العودة إلى قائمة الطلاب
        </a>
    </div>

    {{-- Stepper --}}
    <div class="sc-panel p-5 md:p-6 mb-5">
        @php
            $steps = [
                ['n' => 1, 'label' => 'البيانات الأساسية'],
                ['n' => 2, 'label' => 'جهات الاتصال'],
                ['n' => 3, 'label' => 'العنوان والدرجات'],
            ];
        @endphp

        <div class="sc-stepper" id="wizard-stepper">
            @foreach($steps as $i => $step)
                <div class="sc-step">
                    <div class="sc-step-content">
                        <div data-stepper-circle="{{ $step['n'] }}"
                             class="sc-step-circle {{ $step['n'] === 1 ? 'is-active' : '' }}">
                            {{ $step['n'] }}
                        </div>
                        <span data-stepper-label="{{ $step['n'] }}"
                              class="sc-step-label {{ $step['n'] === 1 ? 'is-active' : '' }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                </div>

                @if($i < count($steps) - 1)
                    <div data-stepper-line="{{ $step['n'] }}"
                         class="sc-step-line"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Form --}}
    <form id="student-wizard-form"
          method="POST"
          action="{{ route('registrar.students.store') }}"
          class="sc-panel overflow-hidden">
        @csrf

        {{-- STEP 1: Basic information --}}
        <div data-panel="1" class="p-5 md:p-8">
            <div class="flex items-start gap-3 mb-7">
                <span class="sc-section-icon">
                    <x-icon name="user" class="w-5 h-5" />
                </span>
                <div>
                    <h2 class="sc-heading text-lg">البيانات الأساسية</h2>
                    <p class="sc-muted text-sm mt-1">
                        أدخل المعلومات الشخصية والأكاديمية للطالب.
                        الحقول المعلّمة بـ <span class="sc-required">*</span> إلزامية.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-5">

                <div class="sc-field md:col-span-2">
                    <label>الاسم الكامل <span class="sc-required">*</span></label>
                    <input type="text"
                           name="full_name"
                           value="{{ old('full_name') }}"
                           required
                           placeholder="مثال: محمد عبدالله أحمد">
                    @error('full_name')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field md:col-span-2">
                    <label>البريد الإلكتروني <span class="sc-required">*</span></label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           dir="ltr"
                           placeholder="name@example.com">
                    @error('email')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>البرنامج الأكاديمي <span class="sc-required">*</span></label>
                    <select name="program_id" id="program-select" required>
                        <option value="">— اختر البرنامج —</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}"
                                @selected(old('program_id') == $program->id)>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>الدفعة الدراسية <span class="sc-required">*</span></label>
                    <select name="batch_id"
                            id="batch-select"
                            required
                            disabled>
                        <option value="">— اختر البرنامج أولاً —</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}"
                                    data-program-id="{{ $batch->program_id }}"
                                    @selected(old('batch_id') == $batch->id)>
                                {{ $batch->name }}
                                @if($batch->code)
                                    — {{ $batch->code }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p id="batch-help" class="sc-muted text-xs mt-2">
                        اختر البرنامج الأكاديمي أولاً لعرض الدفعات التابعة له.
                    </p>
                    @error('batch_id')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>الجنس <span class="sc-required">*</span></label>
                    <select name="gender" required>
                        <option value="">— اختر —</option>
                        <option value="male" @selected(old('gender') === 'male')>ذكر</option>
                        <option value="female" @selected(old('gender') === 'female')>أنثى</option>
                    </select>
                    @error('gender')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>تاريخ الميلاد <span class="sc-required">*</span></label>
                    <input type="date"
                           name="date_of_birth"
                           value="{{ old('date_of_birth') }}"
                           required>
                    @error('date_of_birth')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>الرقم الوطني</label>
                    <input type="text"
                           name="national_id"
                           value="{{ old('national_id') }}"
                           placeholder="اختياري">
                    @error('national_id')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>رقم الهاتف <span class="sc-required">*</span></label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           required
                           placeholder="مثال: 0912345678">
                    @error('phone')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- STEP 2: Contact information --}}
        <div data-panel="2" class="p-5 md:p-8 hidden">
            <div class="flex items-start gap-3 mb-7">
                <span class="sc-section-icon">
                    <x-icon name="phone" class="w-5 h-5" />
                </span>
                <div>
                    <h2 class="sc-heading text-lg">جهات الاتصال</h2>
                    <p class="sc-muted text-sm mt-1">
                        بيانات ولي الأمر والأم. هذه الحقول اختيارية، لكن يُوصى بإكمالها.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-5">

                <div class="sc-field">
                    <label>اسم ولي الأمر / أقرب الأقارب</label>
                    <input type="text"
                           name="next_of_kin_name"
                           value="{{ old('next_of_kin_name') }}"
                           placeholder="مثال: عبدالله أحمد">
                    @error('next_of_kin_name')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>هاتف ولي الأمر</label>
                    <input type="text"
                           name="next_of_kin_phone"
                           value="{{ old('next_of_kin_phone') }}"
                           placeholder="مثال: 0923456789">
                    @error('next_of_kin_phone')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>اسم الأم</label>
                    <input type="text"
                           name="mother_name"
                           value="{{ old('mother_name') }}"
                           placeholder="مثال: فاطمة علي">
                    @error('mother_name')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>هاتف الأم</label>
                    <input type="text"
                           name="mother_phone"
                           value="{{ old('mother_phone') }}"
                           placeholder="مثال: 0934567890">
                    @error('mother_phone')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- STEP 3: Address and grades --}}
        <div data-panel="3" class="p-5 md:p-8 hidden">
            <div class="flex items-start gap-3 mb-7">
                <span class="sc-section-icon">
                    <x-icon name="map-pin" class="w-5 h-5" />
                </span>
                <div>
                    <h2 class="sc-heading text-lg">العنوان والدرجات</h2>
                    <p class="sc-muted text-sm mt-1">
                        أدخل بيانات السكن ودرجة الشهادة الأكاديمية.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-5">

                <div class="sc-field">
                    <label>الولاية</label>
                    <input type="text"
                           name="state"
                           value="{{ old('state') }}"
                           placeholder="مثال: الخرطوم">
                    @error('state')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>المحلية / القسم</label>
                    <input type="text"
                           name="district"
                           value="{{ old('district') }}"
                           placeholder="مثال: بحري">
                    @error('district')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>الحي / المربع</label>
                    <input type="text"
                           name="block"
                           value="{{ old('block') }}"
                           placeholder="مثال: مربع 12">
                    @error('block')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field">
                    <label>درجة الشهادة</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           max="100"
                           name="certificate_score"
                           value="{{ old('certificate_score') }}"
                           placeholder="مثال: 85.5">
                    @error('certificate_score')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sc-field md:col-span-2">
                    <label>العنوان التفصيلي</label>
                    <textarea name="address"
                              rows="3"
                              placeholder="العنوان الكامل...">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="sc-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Finance status notice --}}
            <div class="sc-notice mt-7">
                <span class="sc-notice-icon">
                    <x-icon name="alert-circle" class="w-5 h-5" />
                </span>
                <div>
                    <p class="text-sm font-semibold" style="color:var(--text)">
                        الحالة المالية الافتراضية: قيد الانتظار
                    </p>
                    <p class="sc-muted text-xs mt-1 leading-6">
                        سيتم إنشاء الطالب بحالة مالية
                        <strong dir="ltr">pending</strong>.
                        وتُستكمل الإجراءات المالية وفق الرسوم المعتمدة.
                    </p>
                </div>
            </div>
        </div>

        {{-- Footer navigation --}}
        <div class="sc-footer">
            <button type="button"
                    id="btn-prev"
                    class="sc-button sc-button-secondary hidden">
                <x-icon name="arrow-right" class="w-4 h-4" />
                السابق
            </button>

            <div class="flex-1"></div>

            <button type="button"
                    id="btn-next"
                    class="sc-button sc-button-primary">
                التالي
                <x-icon name="arrow-left" class="w-4 h-4" />
            </button>

            <button type="submit"
                    id="btn-save"
                    class="sc-button sc-button-primary hidden">
                <x-icon name="check" class="w-4 h-4" />
                حفظ الطالب
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('student-wizard-form');

    if (!form) return;

    const panels = Array.from(form.querySelectorAll('[data-panel]'));
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnSave = document.getElementById('btn-save');

    const programSelect = document.getElementById('program-select');
    const batchSelect = document.getElementById('batch-select');
    const batchHelp = document.getElementById('batch-help');

    const total = panels.length;
    let current = 1;

    // Filter batches according to the selected program.
    function filterBatches(preserveSelection = false) {
        const programId = programSelect.value;
        const previousBatch = preserveSelection ? batchSelect.value : '';

        let availableCount = 0;

        Array.from(batchSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const belongsToProgram = option.dataset.programId === programId;

            option.hidden = !belongsToProgram;
            option.disabled = !belongsToProgram;

            if (belongsToProgram) {
                availableCount++;
            }
        });

        batchSelect.disabled = !programId || availableCount === 0;

        if (
            previousBatch &&
            Array.from(batchSelect.options).some(option =>
                option.value === previousBatch &&
                !option.disabled
            )
        ) {
            batchSelect.value = previousBatch;
        } else {
            batchSelect.value = '';
        }

        if (!programId) {
            batchSelect.options[0].textContent = '— اختر البرنامج أولاً —';
            batchHelp.textContent = 'اختر البرنامج الأكاديمي أولاً لعرض الدفعات التابعة له.';
        } else if (availableCount === 0) {
            batchSelect.options[0].textContent = '— لا توجد دفعات نشطة —';
            batchHelp.textContent = 'لا توجد دفعات نشطة لهذا البرنامج حالياً.';
        } else {
            batchSelect.options[0].textContent = '— اختر الدفعة —';
            batchHelp.textContent = 'تظهر هنا الدفعات النشطة التابعة للبرنامج المختار فقط.';
        }
    }

    programSelect.addEventListener('change', function () {
        filterBatches(false);
    });

    // Update stepper appearance.
    function updateStepper(step) {
        document.querySelectorAll('[data-stepper-circle]').forEach(el => {
            const n = parseInt(el.getAttribute('data-stepper-circle'), 10);

            el.classList.remove('is-active', 'is-complete');

            if (n < step) {
                el.classList.add('is-complete');
            } else if (n === step) {
                el.classList.add('is-active');
            }
        });

        document.querySelectorAll('[data-stepper-label]').forEach(el => {
            const n = parseInt(el.getAttribute('data-stepper-label'), 10);

            el.classList.remove('is-active', 'is-complete');

            if (n < step) {
                el.classList.add('is-complete');
            } else if (n === step) {
                el.classList.add('is-active');
            }
        });

        document.querySelectorAll('[data-stepper-line]').forEach(el => {
            const n = parseInt(el.getAttribute('data-stepper-line'), 10);

            el.classList.toggle('is-complete', n < step);
        });
    }

    function showStep(step) {
        current = step;

        panels.forEach(panel => {
            const n = parseInt(panel.getAttribute('data-panel'), 10);
            panel.classList.toggle('hidden', n !== step);
        });

        btnPrev.classList.toggle('hidden', step === 1);

        if (step === total) {
            btnNext.classList.add('hidden');
            btnSave.classList.remove('hidden');
        } else {
            btnNext.classList.remove('hidden');
            btnSave.classList.add('hidden');
        }

        updateStepper(step);

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function validateCurrentPanel() {
        const panel = form.querySelector(`[data-panel="${current}"]`);

        if (!panel) return true;

        const fields = panel.querySelectorAll('input, select, textarea');

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    btnNext.addEventListener('click', function () {
        if (!validateCurrentPanel()) return;

        if (current < total) {
            showStep(current + 1);
        }
    });

    btnPrev.addEventListener('click', function () {
        if (current > 1) {
            showStep(current - 1);
        }
    });

    // Restore the selected program and batch after validation errors.
    filterBatches(true);

    // Initialize the wizard at the step containing validation errors.
    @if($errors->any())
        @php
            $step1Fields = [
                'full_name',
                'email',
                'program_id',
                'batch_id',
                'gender',
                'date_of_birth',
                'national_id',
                'phone'
            ];

            $step2Fields = [
                'next_of_kin_name',
                'next_of_kin_phone',
                'mother_name',
                'mother_phone'
            ];

            $step3Fields = [
                'state',
                'district',
                'block',
                'address',
                'certificate_score'
            ];

            if ($errors->hasAny($step1Fields)) {
                $target = 1;
            } elseif ($errors->hasAny($step2Fields)) {
                $target = 2;
            } else {
                $target = 3;
            }
        @endphp

        showStep({{ $target }});
    @else
        showStep(1);
    @endif
})();
</script>
@endpush