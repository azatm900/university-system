
@extends('layouts.app')

@section('title', __('students.create.title'))

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('registrar.employee.students.index') }}"
               class="inline-flex items-center gap-2 text-sm font-bold text-slate-900 transition hover:text-green-700 dark:text-white dark:hover:text-green-400">
                <i class="bi bi-arrow-right"></i>
                {{ __('students.create.back_to_list') }}
            </a>

            <h1 class="mt-3 text-2xl font-extrabold text-black dark:text-white">
                {{ __('students.create.title') }}
            </h1>

            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                {{ __('students.create.subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-900 shadow-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <i class="bi bi-person-plus text-green-600 dark:text-green-400"></i>
            {{ __('students.create.new_record') }}
        </div>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/60 dark:bg-red-950/30">
            <div class="flex items-center gap-2 font-bold text-red-800 dark:text-red-400">
                <i class="bi bi-exclamation-circle"></i>
                {{ __('students.create.validation_error') }}
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm font-semibold text-red-800 dark:text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

        {{-- Steps progress --}}
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-6 dark:border-slate-700 dark:bg-slate-900/50 sm:px-8">
            <div class="grid grid-cols-3 gap-2 sm:gap-5">

                @foreach([
                    1 => ['icon' => 'bi-person', 'label' => __('students.create.steps.personal')],
                    2 => ['icon' => 'bi-mortarboard', 'label' => __('students.create.steps.academic')],
                    3 => ['icon' => 'bi-people', 'label' => __('students.create.steps.family')],
                ] as $number => $step)
                    <div class="step-indicator flex flex-col items-center gap-2 text-center"
                         data-step-indicator="{{ $number }}">
                        <span class="step-circle flex h-11 w-11 items-center justify-center rounded-full border-2 text-sm font-extrabold shadow-sm">
                            <i class="bi {{ $step['icon'] }}"></i>
                        </span>

                        <span class="text-xs font-extrabold sm:text-sm">
                            {{ $step['label'] }}
                        </span>
                    </div>
                @endforeach

            </div>

            <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                <div id="progressBar"
                     class="h-full rounded-full bg-green-600 transition-all duration-300"
                     style="width: 33.333%">
                </div>
            </div>

            <p id="stepCounter"
               class="mt-3 text-center text-sm font-bold text-slate-900 dark:text-white">
                {{ __('students.create.step_counter', ['current' => 1, 'total' => 3]) }}
            </p>
        </div>

        <form method="POST"
              action="{{ route('registrar.employee.students.store') }}"
              id="studentForm"
              class="p-4 sm:p-8">
            @csrf

            {{-- Step 1: Personal information --}}
            <section class="form-step space-y-6" data-step="1">
                <div>
                    <h2 class="text-lg font-extrabold text-black dark:text-white">
                        {{ __('students.create.steps.personal') }}
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                        {{ __('students.create.personal_description') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="full_name" class="form-label">
                            {{ __('students.create.fields.full_name') }}
                            <span class="text-red-600">*</span>
                        </label>
                        <input id="full_name" type="text" name="full_name"
                               value="{{ old('full_name') }}"
                               class="form-input"
                               autocomplete="name" required>
                        @error('full_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">
                            {{ __('students.fields.email') }}
                            <span class="text-red-600">*</span>
                        </label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email') }}"
                               class="form-input"
                               autocomplete="email" required>
                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="national_id" class="form-label">
                            {{ __('students.fields.national_id') }}
                        </label>
                        <input id="national_id" type="text" name="national_id"
                               value="{{ old('national_id') }}"
                               class="form-input">
                        @error('national_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_of_birth" class="form-label">
                            {{ __('students.fields.date_of_birth') }}
                        </label>
                        <input id="date_of_birth" type="date" name="date_of_birth"
                               value="{{ old('date_of_birth') }}"
                               class="form-input" required>
                        @error('date_of_birth')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="form-label">
                            {{ __('students.fields.gender') }}
                        </label>
                        <select id="gender" name="gender" class="form-input" required>
                            <option value="">{{ __('students.create.fields.choose_gender') }}</option>
                            <option value="male" @selected(old('gender') === 'male')>
                                {{ __('students.genders.male') }}
                            </option>
                            <option value="female" @selected(old('gender') === 'female')>
                                {{ __('students.genders.female') }}
                            </option>
                        </select>
                        @error('gender')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="form-label">
                            {{ __('students.fields.phone') }}
                        </label>
                        <input id="phone" type="text" name="phone"
                               value="{{ old('phone') }}"
                               class="form-input"
                               autocomplete="tel" required>
                        @error('phone')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="form-label">
                            {{ __('students.fields.address') }}
                        </label>
                        <textarea id="address" name="address" rows="3"
                                  class="form-input">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Step 2: Academic information --}}
            <section class="form-step hidden space-y-6" data-step="2">
                <div>
                    <h2 class="text-lg font-extrabold text-black dark:text-white">
                        {{ __('students.create.steps.academic') }}
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                        {{ __('students.create.academic_description') }}
                    </p>
                </div>

                <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-900/60 dark:bg-blue-950/30">
                    <div class="flex items-start gap-3">
                        <i class="bi bi-info-circle mt-0.5 text-lg text-blue-700 dark:text-blue-400"></i>
                        <p class="text-sm font-semibold leading-6 text-blue-950 dark:text-blue-200">
                            {{ __('students.create.fees_notice') }}
                        </p>
                    </div>
                </div>

                {{-- البرنامج الأكاديمي --}}
                <div class="max-w-2xl">
                    <label for="program_id" class="form-label">
                        {{ __('students.fields.program') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <select id="program_id" name="program_id"
                            class="form-input" required>
                        <option value="">
                            {{ __('students.create.fields.choose_program') }}
                        </option>

                        @foreach($programs as $program)
                            <option value="{{ $program->id }}"
                                @selected(old('program_id') == $program->id)>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_id')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- الدفعة الدراسية --}}
                <div class="max-w-2xl">
                    <label for="batch_id" class="form-label">
                        الدفعة الدراسية
                        <span class="text-red-600">*</span>
                    </label>

                    <select id="batch_id"
                            name="batch_id"
                            class="form-input"
                            required>
                        <option value="">اختر الدفعة الدراسية</option>

                        @foreach($batches as $batch)
                            <option
                                value="{{ $batch->id }}"
                                data-program-id="{{ $batch->program_id }}"
                                @selected(old('batch_id') == $batch->id)>
                                {{ $batch->name }} - {{ $batch->admission_year }}
                            </option>
                        @endforeach
                    </select>

                    <p id="batchHelp"
                       class="mt-2 text-sm font-semibold text-slate-600 dark:text-slate-300">
                        اختر البرنامج أولاً لعرض الدفعات التابعة له.
                    </p>

                    @error('batch_id')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Step 3: Family and address --}}
            <section class="form-step hidden space-y-6" data-step="3">
                <div>
                    <h2 class="text-lg font-extrabold text-black dark:text-white">
                        {{ __('students.create.steps.family') }}
                    </h2>
                    <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                        {{ __('students.create.family_description') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="next_of_kin_name" class="form-label">
                            {{ __('students.create.fields.next_of_kin_name') }}
                        </label>
                        <input id="next_of_kin_name" type="text" name="next_of_kin_name"
                               value="{{ old('next_of_kin_name') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="next_of_kin_phone" class="form-label">
                            {{ __('students.create.fields.next_of_kin_phone') }}
                        </label>
                        <input id="next_of_kin_phone" type="text" name="next_of_kin_phone"
                               value="{{ old('next_of_kin_phone') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="mother_name" class="form-label">
                            {{ __('students.create.fields.mother_name') }}
                        </label>
                        <input id="mother_name" type="text" name="mother_name"
                               value="{{ old('mother_name') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="mother_phone" class="form-label">
                            {{ __('students.create.fields.mother_phone') }}
                        </label>
                        <input id="mother_phone" type="text" name="mother_phone"
                               value="{{ old('mother_phone') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="state" class="form-label">
                            {{ __('students.create.fields.state') }}
                        </label>
                        <input id="state" type="text" name="state"
                               value="{{ old('state') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="district" class="form-label">
                            {{ __('students.create.fields.district') }}
                        </label>
                        <input id="district" type="text" name="district"
                               value="{{ old('district') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="block" class="form-label">
                            {{ __('students.create.fields.block') }}
                        </label>
                        <input id="block" type="text" name="block"
                               value="{{ old('block') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="occupation" class="form-label">
                            {{ __('students.create.fields.occupation') }}
                        </label>
                        <input id="occupation" type="text" name="occupation"
                               value="{{ old('occupation') }}"
                               class="form-input">
                    </div>

                    <div class="md:col-span-2">
                        <label for="appointment_date" class="form-label">
                            {{ __('students.create.fields.appointment_date') }}
                        </label>
                        <input id="appointment_date" type="date" name="appointment_date"
                               value="{{ old('appointment_date') }}"
                               class="form-input max-w-md">
                    </div>

                </div>

                <div class="rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-900/60 dark:bg-green-950/30">
                    <div class="flex items-start gap-3">
                        <i class="bi bi-shield-check mt-0.5 text-lg text-green-700 dark:text-green-400"></i>
                        <p class="text-sm font-semibold leading-6 text-green-950 dark:text-green-200">
                            {{ __('students.create.account_notice') }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Navigation --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">

                <button type="button" id="prevStep"
                        class="hidden min-h-12 w-full items-center justify-center gap-2 rounded-xl border-2 border-green-600 bg-white px-5 py-3 text-sm font-extrabold text-green-800 transition hover:bg-green-50 focus:outline-none focus:ring-4 focus:ring-green-500/30 dark:border-green-500 dark:bg-slate-800 dark:text-green-400 dark:hover:bg-slate-700 sm:w-auto">
                    <i class="bi bi-arrow-right"></i>
                    {{ __('students.create.previous') }}
                </button>

                <span class="hidden sm:block"></span>

                <button type="button" id="nextStep"
                        class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30 sm:w-auto">
                    {{ __('students.create.next') }}
                    <i class="bi bi-arrow-left"></i>
                </button>

                <button type="submit" id="submitForm"
                        class="hidden min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30 sm:w-auto">
                    <i class="bi bi-check-circle"></i>
                    {{ __('students.create.submit') }}
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    .form-label {
        display: block;
        margin-bottom: .5rem;
        font-size: .875rem;
        font-weight: 800;
        color: #111827;
    }

    .dark .form-label {
        color: #f8fafc;
    }

    .form-input {
        display: block;
        width: 100%;
        min-height: 46px;
        border: 1px solid #94a3b8;
        border-radius: .75rem;
        background-color: #fff;
        padding: .7rem .85rem;
        color: #111827;
        font-size: .9rem;
        font-weight: 600;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgb(22 163 74 / 18%);
    }

    .dark .form-input {
        border-color: #64748b;
        background-color: #0f172a;
        color: #f8fafc;
    }

    .dark .form-input:focus {
        border-color: #4ade80;
        box-shadow: 0 0 0 3px rgb(74 222 128 / 18%);
    }

    .form-input option {
        background-color: #fff;
        color: #111827;
    }

    .dark .form-input option {
        background-color: #0f172a;
        color: #f8fafc;
    }

    .field-error {
        margin-top: .35rem;
        font-size: .8rem;
        font-weight: 700;
        color: #dc2626;
    }

    .step-indicator {
        color: #1e293b;
        transition: color .2s;
    }

    .dark .step-indicator {
        color: #e2e8f0;
    }

    .step-circle {
        border-color: #94a3b8;
        background: #fff;
        color: #1e293b;
    }

    .dark .step-circle {
        border-color: #64748b;
        background: #1e293b;
        color: #f8fafc;
    }

    .step-indicator.active,
    .step-indicator.completed {
        color: #15803d;
    }

    .step-indicator.active .step-circle,
    .step-indicator.completed .step-circle {
        border-color: #16a34a;
        background: #16a34a;
        color: #fff;
    }

    .dark .step-indicator.active,
    .dark .step-indicator.completed {
        color: #4ade80;
    }

    button:focus-visible,
    a:focus-visible {
        outline: 3px solid rgb(22 163 74 / 45%);
        outline-offset: 3px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 1;
    const totalSteps = 3;

    const form = document.getElementById('studentForm');
    const steps = document.querySelectorAll('.form-step');
    const indicators = document.querySelectorAll('[data-step-indicator]');
    const nextButton = document.getElementById('nextStep');
    const prevButton = document.getElementById('prevStep');
    const submitButton = document.getElementById('submitForm');
    const progressBar = document.getElementById('progressBar');
    const stepCounter = document.getElementById('stepCounter');

    const programSelect = document.getElementById('program_id');
    const batchSelect = document.getElementById('batch_id');
    const batchHelp = document.getElementById('batchHelp');

    // عرض دفعات البرنامج المختار فقط.
    function updateBatches(resetSelection = false) {
        const programId = programSelect.value;
        let availableCount = 0;

        if (resetSelection) {
            batchSelect.value = '';
        }

        Array.from(batchSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const matches = option.dataset.programId === programId;

            option.hidden = !matches;
            option.disabled = !matches;

            if (matches) {
                availableCount++;
            }
        });

        // تبقى القائمة مفعّلة حتى يمنع required تجاوز الاختيار.
        batchSelect.disabled = false;

        if (!programId) {
            batchHelp.textContent = 'اختر البرنامج أولاً لعرض الدفعات التابعة له.';
        } else if (availableCount === 0) {
            batchHelp.textContent = 'لا توجد دفعات نشطة لهذا البرنامج حالياً. يرجى مراجعة مدير وحدة المسجل.';
        } else {
            batchHelp.textContent = 'اختر الدفعة التي سيلتحق بها الطالب.';
        }

        if (
            batchSelect.selectedOptions.length &&
            batchSelect.selectedOptions[0].disabled
        ) {
            batchSelect.value = '';
        }
    }

    programSelect.addEventListener('change', function () {
        updateBatches(true);
    });

    updateBatches(false);

    const counterTemplate = @json(__('students.create.step_counter', [
        'current' => '__CURRENT__',
        'total' => '__TOTAL__'
    ]));

    function showStep(step) {
        currentStep = step;

        steps.forEach(element => {
            element.classList.toggle(
                'hidden',
                Number(element.dataset.step) !== step
            );
        });

        indicators.forEach(element => {
            const number = Number(element.dataset.stepIndicator);
            const circle = element.querySelector('.step-circle');

            element.classList.toggle('active', number === step);
            element.classList.toggle('completed', number < step);

            circle.innerHTML = number < step
                ? '<i class="bi bi-check-lg"></i>'
                : number;
        });

        prevButton.classList.toggle('hidden', step === 1);
        prevButton.classList.toggle('inline-flex', step !== 1);

        nextButton.classList.toggle('hidden', step === totalSteps);
        submitButton.classList.toggle('hidden', step !== totalSteps);
        submitButton.classList.toggle('inline-flex', step === totalSteps);

        progressBar.style.width = (step / totalSteps * 100) + '%';

        stepCounter.textContent = counterTemplate
            .replace('__CURRENT__', step)
            .replace('__TOTAL__', totalSteps);
    }

    function validateCurrentStep() {
        const currentSection = document.querySelector(
            '.form-step[data-step="' + currentStep + '"]'
        );

        const fields = currentSection.querySelectorAll(
            'input:not([type="hidden"]), select, textarea'
        );

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                field.focus();
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', function () {
        if (validateCurrentStep() && currentStep < totalSteps) {
            showStep(currentStep + 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    prevButton.addEventListener('click', function () {
        if (currentStep > 1) {
            showStep(currentStep - 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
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
