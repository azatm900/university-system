@extends('layouts.app')

@section('title', 'تسجيل طالب جديد')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                تسجيل طالب جديد
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                إدخال البيانات الأساسية وإنشاء الملف الأكاديمي للطالب.
            </p>
        </div>

        <a href="{{ route('registrar.employee.students.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
            <i class="fas fa-arrow-right"></i>
            العودة إلى الطلاب
        </a>
    </div>

    {{-- Progress --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-slate-800 dark:text-white" id="stepTitle">
                    البيانات الشخصية
                </p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400" id="stepDescription">
                    أدخل المعلومات الشخصية للطالب.
                </p>
            </div>
            <span class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">
                <span id="stepNumber">1</span> / 3
            </span>
        </div>

        <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-700">
            <div id="progressBar"
                 class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                 style="width: 33.333%">
            </div>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300">
            <p class="mb-2 font-bold">يرجى مراجعة البيانات التالية:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('registrar.employee.students.store') }}"
          id="studentForm"
          class="space-y-6">
        @csrf

        {{-- Step 1: Personal Information --}}
        <section class="wizard-step space-y-6" data-step="1">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800 dark:text-white">البيانات الشخصية</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">المعلومات الأساسية للطالب</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            الاسم الرباعي <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="full_name" required
                               value="{{ old('full_name') }}"
                               placeholder="أدخل الاسم الكامل"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            البريد الإلكتروني <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" required
                               value="{{ old('email') }}"
                               placeholder="student@example.com"
                               dir="ltr"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            الرقم الوطني
                        </label>
                        <input type="text" name="national_id"
                               value="{{ old('national_id') }}"
                               placeholder="أدخل الرقم الوطني"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            تاريخ الميلاد <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="date_of_birth" required
                               max="{{ now()->toDateString() }}"
                               value="{{ old('date_of_birth') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            الجنس <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                            <option value="">اختر الجنس</option>
                            <option value="male" @selected(old('gender') === 'male')>ذكر</option>
                            <option value="female" @selected(old('gender') === 'female')>أنثى</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            رقم الهاتف <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" required
                               value="{{ old('phone') }}"
                               placeholder="أدخل رقم الهاتف"
                               dir="ltr"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>
                </div>
            </div>
        </section>

        {{-- Step 2: Academic Information --}}
        <section class="wizard-step hidden space-y-6" data-step="2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800 dark:text-white">البيانات الأكاديمية</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تحديد البرنامج الأكاديمي للطالب</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            البرنامج الأكاديمي <span class="text-red-500">*</span>
                        </label>
                        <select name="program_id" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                            <option value="">اختر البرنامج الأكاديمي</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}" @selected((string) old('program_id') === (string) $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            يتم اختيار البرنامج المعتمد فقط. لا يستطيع موظف المسجل تعديل رسوم البرنامج.
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            نتيجة الشهادة الثانوية
                        </label>
                        <input type="text" name="certificate_score"
                               value="{{ old('certificate_score') }}"
                               placeholder="أدخل النسبة أو النتيجة"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4 dark:border-indigo-900/50 dark:bg-indigo-900/20">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle mt-0.5 text-indigo-600 dark:text-indigo-300"></i>
                            <div>
                                <p class="text-sm font-semibold text-indigo-800 dark:text-indigo-200">
                                    تنبيه بخصوص التسجيل الأكاديمي
                                </p>
                                <p class="mt-1 text-xs leading-6 text-indigo-700 dark:text-indigo-300">
                                    تسجيل الطالب هنا ينشئ ملفه ويربطه بالبرنامج فقط. تسجيله في المقررات يتم لاحقاً وفق الإجراءات الأكاديمية المعتمدة.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Step 3: Contact and Family Information --}}
        <section class="wizard-step hidden space-y-6" data-step="3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                        <i class="fas fa-address-book"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800 dark:text-white">بيانات الاتصال والأسرة</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">معلومات التواصل والعنوان</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            اسم ولي الأمر
                        </label>
                        <input type="text" name="next_of_kin_name"
                               value="{{ old('next_of_kin_name') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            هاتف ولي الأمر
                        </label>
                        <input type="tel" name="next_of_kin_phone"
                               value="{{ old('next_of_kin_phone') }}"
                               dir="ltr"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            اسم الأم
                        </label>
                        <input type="text" name="mother_name"
                               value="{{ old('mother_name') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            هاتف الأم
                        </label>
                        <input type="tel" name="mother_phone"
                               value="{{ old('mother_phone') }}"
                               dir="ltr"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            الولاية
                        </label>
                        <input type="text" name="state"
                               value="{{ old('state') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            المحلية
                        </label>
                        <input type="text" name="district"
                               value="{{ old('district') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            الحي / المربع
                        </label>
                        <input type="text" name="block"
                               value="{{ old('block') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            العنوان بالتفصيل
                        </label>
                        <textarea name="address" rows="3"
                                  class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/50 dark:bg-amber-900/20">
                <div class="flex items-start gap-3">
                    <i class="fas fa-shield-alt mt-0.5 text-amber-600 dark:text-amber-300"></i>
                    <div>
                        <p class="text-sm font-bold text-amber-800 dark:text-amber-200">
                            مراجعة البيانات قبل الحفظ
                        </p>
                        <p class="mt-1 text-xs leading-6 text-amber-700 dark:text-amber-300">
                            تأكد من صحة البيانات المدخلة. سيُنشأ الملف الأكاديمي للطالب، أما الإجراءات المالية وإنشاء حساب الطالب فتتم وفق الإجراءات المالية المعتمدة.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Navigation --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            <button type="button" id="previousButton"
                    class="hidden items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                <i class="fas fa-arrow-right"></i>
                السابق
            </button>

            <div class="flex flex-col gap-3 sm:mr-auto sm:flex-row">
                <a href="{{ route('registrar.employee.students.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700">
                    إلغاء
                </a>

                <button type="button" id="nextButton"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    التالي
                    <i class="fas fa-arrow-left"></i>
                </button>

                <button type="submit" id="submitButton"
                        class="hidden items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <i class="fas fa-check-circle"></i>
                    حفظ ملف الطالب
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const steps = Array.from(document.querySelectorAll('.wizard-step'));
    const nextButton = document.getElementById('nextButton');
    const previousButton = document.getElementById('previousButton');
    const submitButton = document.getElementById('submitButton');
    const progressBar = document.getElementById('progressBar');
    const stepNumber = document.getElementById('stepNumber');
    const stepTitle = document.getElementById('stepTitle');
    const stepDescription = document.getElementById('stepDescription');
    const form = document.getElementById('studentForm');

    const titles = [
        'البيانات الشخصية',
        'البيانات الأكاديمية',
        'بيانات الاتصال والأسرة'
    ];

    const descriptions = [
        'أدخل المعلومات الشخصية للطالب.',
        'حدد البرنامج الأكاديمي وأدخل بيانات الشهادة.',
        'أدخل معلومات الأسرة والعنوان.'
    ];

    let currentStep = 1;

    function showStep(step) {
        currentStep = step;

        steps.forEach(section => {
            section.classList.toggle(
                'hidden',
                Number(section.dataset.step) !== currentStep
            );
        });

        stepNumber.textContent = currentStep;
        stepTitle.textContent = titles[currentStep - 1];
        stepDescription.textContent = descriptions[currentStep - 1];
        progressBar.style.width = (currentStep / steps.length * 100) + '%';

        previousButton.classList.toggle('hidden', currentStep === 1);
        previousButton.classList.toggle('inline-flex', currentStep !== 1);

        nextButton.classList.toggle('hidden', currentStep === steps.length);
        nextButton.classList.toggle('inline-flex', currentStep !== steps.length);

        submitButton.classList.toggle('hidden', currentStep !== steps.length);
        submitButton.classList.toggle('inline-flex', currentStep === steps.length);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateCurrentStep() {
        const currentSection = steps.find(
            section => Number(section.dataset.step) === currentStep
        );

        const fields = currentSection.querySelectorAll(
            'input[required], select[required], textarea[required]'
        );

        for (const field of fields) {
            if (!field.reportValidity()) {
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', function () {
        if (!validateCurrentStep()) return;

        if (currentStep < steps.length) {
            showStep(currentStep + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStep > 1) {
            showStep(currentStep - 1);
        }
    });

    form.addEventListener('submit', function (event) {
        if (!validateCurrentStep()) {
            event.preventDefault();
        }
    });

    showStep(1);
});
</script>
@endsection
