@extends('layouts.app')

@section('title', __('students.actions.edit'))

@section('content')
@php
    $genderValue = $student->gender instanceof \BackedEnum
        ? $student->gender->value
        : $student->gender;

    $statusValue = $student->status instanceof \BackedEnum
        ? $student->status->value
        : $student->status;

    $financeValue = $student->finance_status instanceof \BackedEnum
        ? $student->finance_status->value
        : $student->finance_status;

    $dateValue = fn ($value) => $value
        ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d')
        : '';

    $inputClass = 'student-edit-input';
    $labelClass = 'student-edit-label';
    $errorClass = 'student-edit-error';
@endphp

<div class="student-edit-page space-y-6">

    {{-- Header --}}
    <header class="student-edit-header">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('registrar.students.index') }}" class="hover:text-teal-700">
                    الطلاب
                </a>
                <x-icon name="chevron-down" :size="14" class="rotate-90" />
                <a href="{{ route('registrar.students.show', $student) }}" class="hover:text-teal-700">
                    ملف الطالب
                </a>
                <x-icon name="chevron-down" :size="14" class="rotate-90" />
                <span>تعديل البيانات</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                تعديل بيانات الطالب
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                تحديث البيانات الشخصية والأكاديمية والمالية للطالب.
            </p>
        </div>

        <a href="{{ route('registrar.students.show', $student) }}"
           class="student-edit-back">
            <x-icon name="arrow-left" :size="17" />
            <span>العودة إلى الملف</span>
        </a>
    </header>

    {{-- Student identity --}}
    <section class="student-edit-identity">
        <div class="student-edit-avatar">
            @if ($student->photo)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo) }}"
                    alt="صورة الطالب"
                >
            @else
                <x-icon name="user-round" :size="30" />
            @endif
        </div>

        <div class="min-w-0 flex-1">
            <div class="font-bold text-slate-900 dark:text-white text-lg">
                {{ $student->full_name ?: ($student->user?->name ?? '—') }}
            </div>
            <div class="text-sm text-slate-500 mt-1">
                {{ $student->student_number }}
            </div>
        </div>

        <div class="student-edit-identity-meta">
            <span class="student-edit-meta-label">الرقم الجامعي</span>
            <strong dir="ltr">{{ $student->student_number }}</strong>
        </div>
    </section>

    @if ($errors->any())
        <div class="student-edit-alert student-edit-alert-error">
            <x-icon name="alert-circle" :size="19" />
            <div>
                <strong>تعذر حفظ البيانات.</strong>
                <p>يرجى مراجعة الحقول الموضحة أدناه.</p>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('registrar.students.update', $student) }}"
        enctype="multipart/form-data"
        class="space-y-5"
    >
        @csrf
        @method('PUT')

        {{-- Section 1: Basic and academic information --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="user-round" :size="20" />
                </div>
                <div>
                    <h2>البيانات الأساسية والأكاديمية</h2>
                    <p>المعلومات التعريفية والبرنامج والدفعة والحالة الدراسية.</p>
                </div>
            </div>

            <div class="student-edit-grid">
                <div>
                    <label class="{{ $labelClass }}">الاسم الكامل <span>*</span></label>
                    <input
                        type="text"
                        name="full_name"
                        value="{{ old('full_name', $student->full_name ?: $student->user?->name) }}"
                        required
                        maxlength="255"
                        class="{{ $inputClass }}"
                    >
                    @error('full_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">البريد الإلكتروني</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $student->email ?: $student->user?->email) }}"
                        dir="ltr"
                        autocomplete="email"
                        class="{{ $inputClass }}"
                    >
                    @error('email')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الرقم الجامعي</label>
                    <input
                        type="text"
                        value="{{ $student->student_number }}"
                        dir="ltr"
                        readonly
                        class="{{ $inputClass }} student-edit-readonly"
                    >
                    <p class="student-edit-hint">الرقم الجامعي ثابت ولا يتغير من هذه الصفحة.</p>
                </div>

                <div>
                    <label class="{{ $labelClass }}">البرنامج الأكاديمي <span>*</span></label>
                    <select name="program_id" id="program_id" required class="{{ $inputClass }}">
                        @foreach ($programs as $program)
                            <option
                                value="{{ $program->id }}"
                                @selected((string) old('program_id', $student->program_id) === (string) $program->id)
                            >
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الدفعة</label>
                    <select name="batch_id" id="batch_id" class="{{ $inputClass }}">
                        <option value="">بدون دفعة</option>
                        @foreach ($batches as $batch)
                            <option
                                value="{{ $batch->id }}"
                                data-program="{{ $batch->program_id }}"
                                @selected((string) old('batch_id', $student->batch_id) === (string) $batch->id)
                            >
                                {{ $batch->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('batch_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">تاريخ الالتحاق <span>*</span></label>
                    <input
                        type="date"
                        name="enrollment_date"
                        value="{{ old('enrollment_date', $dateValue($student->enrollment_date)) }}"
                        required
                        class="{{ $inputClass }}"
                    >
                    @error('enrollment_date')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                {{-- Project defense date --}}
                <div>
                    <label class="{{ $labelClass }}">تاريخ مناقشة مشروع التخرج</label>
                    <input
                        type="date"
                        name="project_defended_at"
                        value="{{ old('project_defended_at', $dateValue($student->project_defended_at)) }}"
                        max="{{ now()->format('Y-m-d') }}"
                        class="{{ $inputClass }}"
                    >
                    <p class="student-edit-hint">
                        يُسجل هذا التاريخ بعد إتمام مناقشة مشروع التخرج بنجاح.
                        اترك الحقل فارغاً إذا لم تتم المناقشة.
                    </p>
                    @error('project_defended_at')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الحالة الأكاديمية <span>*</span></label>
                    <select name="status" required class="{{ $inputClass }}">
                        @foreach (\App\Enums\StudentStatus::cases() as $status)
                            <option
                                value="{{ $status->value }}"
                                @selected(old('status', $statusValue) === $status->value)
                            >
                                {{ __('students.statuses.' . $status->value) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">المستوى الدراسي</label>
                    <input
                        type="number"
                        value="{{ $student->level }}"
                        readonly
                        class="{{ $inputClass }} student-edit-readonly"
                    >
                    <p class="student-edit-hint">يعرض المستوى الحالي دون تغييره هنا.</p>
                </div>
            </div>
        </section>

        {{-- Section 2: Personal information --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="contact" :size="20" />
                </div>
                <div>
                    <h2>البيانات الشخصية والاتصال</h2>
                    <p>المعلومات الشخصية ووسائل التواصل والعنوان.</p>
                </div>
            </div>

            <div class="student-edit-grid">
                <div>
                    <label class="{{ $labelClass }}">الرقم الوطني</label>
                    <input type="text" name="national_id"
                           value="{{ old('national_id', $student->national_id) }}"
                           class="{{ $inputClass }}">
                    @error('national_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">تاريخ الميلاد <span>*</span></label>
                    <input type="date" name="date_of_birth"
                           value="{{ old('date_of_birth', $dateValue($student->date_of_birth)) }}"
                           required class="{{ $inputClass }}">
                    @error('date_of_birth')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">النوع <span>*</span></label>
                    <select name="gender" required class="{{ $inputClass }}">
                        @foreach (\App\Enums\StudentGender::cases() as $gender)
                            <option value="{{ $gender->value }}"
                                @selected(old('gender', $genderValue) === $gender->value)>
                                {{ __('students.genders.' . $gender->value) }}
                            </option>
                        @endforeach
                    </select>
                    @error('gender')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">رقم الهاتف</label>
                    <input type="tel" name="phone"
                           value="{{ old('phone', $student->phone) }}"
                           dir="ltr" class="{{ $inputClass }}">
                    @error('phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">المهنة</label>
                    <input type="text" name="occupation"
                           value="{{ old('occupation', $student->occupation) }}"
                           class="{{ $inputClass }}">
                    @error('occupation')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">تاريخ التعيين</label>
                    <input type="date" name="appointment_date"
                           value="{{ old('appointment_date', $dateValue($student->appointment_date)) }}"
                           class="{{ $inputClass }}">
                    @error('appointment_date')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}">العنوان التفصيلي</label>
                    <textarea name="address" rows="3" maxlength="500"
                              class="{{ $inputClass }}">{{ old('address', $student->address) }}</textarea>
                    @error('address')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الولاية</label>
                    <input type="text" name="state"
                           value="{{ old('state', $student->state) }}"
                           class="{{ $inputClass }}">
                    @error('state')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">المحلية</label>
                    <input type="text" name="district"
                           value="{{ old('district', $student->district) }}"
                           class="{{ $inputClass }}">
                    @error('district')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الحي / المربع</label>
                    <input type="text" name="block"
                           value="{{ old('block', $student->block) }}"
                           class="{{ $inputClass }}">
                    @error('block')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Section 3: Family --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="users" :size="20" />
                </div>
                <div>
                    <h2>بيانات الأسرة وجهات الاتصال</h2>
                    <p>بيانات أقرب الأقارب ووسائل التواصل معهم.</p>
                </div>
            </div>

            <div class="student-edit-grid">
                <div>
                    <label class="{{ $labelClass }}">اسم أقرب الأقارب</label>
                    <input type="text" name="next_of_kin_name"
                           value="{{ old('next_of_kin_name', $student->next_of_kin_name) }}"
                           class="{{ $inputClass }}">
                    @error('next_of_kin_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">هاتف أقرب الأقارب</label>
                    <input type="tel" name="next_of_kin_phone"
                           value="{{ old('next_of_kin_phone', $student->next_of_kin_phone) }}"
                           dir="ltr" class="{{ $inputClass }}">
                    @error('next_of_kin_phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">اسم الأم</label>
                    <input type="text" name="mother_name"
                           value="{{ old('mother_name', $student->mother_name) }}"
                           class="{{ $inputClass }}">
                    @error('mother_name')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">هاتف الأم</label>
                    <input type="tel" name="mother_phone"
                           value="{{ old('mother_phone', $student->mother_phone) }}"
                           dir="ltr" class="{{ $inputClass }}">
                    @error('mother_phone')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Section 4: Previous certificate --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="graduation-cap" :size="20" />
                </div>
                <div>
                    <h2>الشهادة السابقة</h2>
                    <p>بيانات المؤهل والشهادة التي استند إليها قبول الطالب.</p>
                </div>
            </div>

            <div class="student-edit-grid">
                <div>
                    <label class="{{ $labelClass }}">نوع الشهادة</label>
                    <input type="text" name="certificate_type"
                           value="{{ old('certificate_type', $student->certificate_type) }}"
                           class="{{ $inputClass }}">
                    @error('certificate_type')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">تاريخ الشهادة</label>
                    <input type="date" name="certificate_date"
                           value="{{ old('certificate_date', $dateValue($student->certificate_date)) }}"
                           class="{{ $inputClass }}">
                    @error('certificate_date')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">النسبة / الدرجة</label>
                    <input type="text" name="certificate_score"
                           value="{{ old('certificate_score', $student->certificate_score) }}"
                           class="{{ $inputClass }}">
                    @error('certificate_score')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}">ملاحظات أكاديمية</label>
                    <textarea name="academic_notes" rows="4"
                              class="{{ $inputClass }}">{{ old('academic_notes', $student->academic_notes) }}</textarea>
                    @error('academic_notes')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Section 5: Financial information --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="wallet" :size="20" />
                </div>
                <div>
                    <h2>البيانات المالية الأولية</h2>
                    <p>رسوم التسجيل والرسوم الدراسية وأرقام الإيصالات وحالة السداد.</p>
                </div>
            </div>

            <div class="student-edit-grid">
                <div>
                    <label class="{{ $labelClass }}">رسوم التسجيل</label>
                    <input
                        type="number"
                        name="registration_fee"
                        value="{{ old('registration_fee', $student->registration_fee) }}"
                        min="0"
                        step="0.01"
                        dir="ltr"
                        class="{{ $inputClass }}"
                    >
                    @error('registration_fee')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">رسوم التسجيل كتابةً</label>
                    <input
                        type="text"
                        name="registration_fee_words"
                        value="{{ old('registration_fee_words', $student->registration_fee_words) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('registration_fee_words')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">رقم إيصال التسجيل</label>
                    <input
                        type="text"
                        name="registration_receipt_no"
                        value="{{ old('registration_receipt_no', $student->registration_receipt_no) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('registration_receipt_no')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الرسوم الدراسية</label>
                    <input
                        type="number"
                        name="tuition_fee"
                        value="{{ old('tuition_fee', $student->tuition_fee) }}"
                        min="0"
                        step="0.01"
                        dir="ltr"
                        class="{{ $inputClass }}"
                    >
                    @error('tuition_fee')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الرسوم الدراسية كتابةً</label>
                    <input
                        type="text"
                        name="tuition_fee_words"
                        value="{{ old('tuition_fee_words', $student->tuition_fee_words) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('tuition_fee_words')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">رقم إيصال الرسوم الدراسية</label>
                    <input
                        type="text"
                        name="tuition_receipt_no"
                        value="{{ old('tuition_receipt_no', $student->tuition_receipt_no) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('tuition_receipt_no')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">اسم المحاسب</label>
                    <input
                        type="text"
                        name="accountant_name"
                        value="{{ old('accountant_name', $student->accountant_name) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('accountant_name')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">اسم المسجل</label>
                    <input
                        type="text"
                        name="registrar_name"
                        value="{{ old('registrar_name', $student->registrar_name) }}"
                        class="{{ $inputClass }}"
                    >
                    @error('registrar_name')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">الحالة المالية</label>
                    <select name="finance_status" class="{{ $inputClass }}">
                        <option value="pending" @selected(old('finance_status', $financeValue) === 'pending')>معلق</option>
                        <option value="partial" @selected(old('finance_status', $financeValue) === 'partial')>سداد جزئي</option>
                        <option value="paid" @selected(old('finance_status', $financeValue) === 'paid')>مسدد</option>
                    </select>
                    @error('finance_status')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Section 6: Photo --}}
        <section class="student-edit-section">
            <div class="student-edit-section-header">
                <div class="student-edit-section-icon">
                    <x-icon name="image" :size="20" />
                </div>
                <div>
                    <h2>صورة الطالب</h2>
                    <p>تحديث الصورة الشخصية عند الحاجة.</p>
                </div>
            </div>

            <div class="student-edit-photo-layout">
                <div class="student-edit-current-photo">
                    @if ($student->photo)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo) }}"
                            alt="صورة الطالب الحالية"
                        >
                    @else
                        <x-icon name="user-round" :size="32" />
                    @endif
                </div>

                <div class="flex-1 min-w-0">
                    <label class="{{ $labelClass }}">اختيار صورة جديدة</label>
                    <input
                        type="file"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="{{ $inputClass }}"
                    >
                    <p class="student-edit-hint">
                        الصيغ المدعومة: JPG، PNG، WEBP. الحد الأقصى 2MB.
                        اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.
                    </p>
                    @error('photo')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Actions --}}
        <div class="student-edit-actions">
            <a href="{{ route('registrar.students.show', $student) }}"
               class="student-edit-cancel">
                إلغاء
            </a>

            <button type="submit" class="student-edit-submit">
                <x-icon name="check-circle" :size="18" />
                <span>حفظ التعديلات</span>
            </button>
        </div>
    </form>
</div>

<style>
.student-edit-page {
    --student-accent: #0d9488;
    --student-accent-dark: #115e59;
    color: #0f172a;
}

.student-edit-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    flex-wrap: wrap;
}

.student-edit-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 42px;
    padding: 0 15px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    color: #334155;
    font-size: 13px;
    font-weight: 650;
    text-decoration: none;
    transition: .18s ease;
}

.student-edit-back:hover,
.student-edit-cancel:hover {
    border-color: #99f6e4;
    background: #f0fdfa;
    color: #115e59;
}

.student-edit-identity {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
}

.student-edit-avatar,
.student-edit-current-photo {
    width: 64px;
    height: 64px;
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 13px;
    background: #f0fdfa;
    color: #0f766e;
}

.student-edit-avatar img,
.student-edit-current-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.student-edit-identity-meta {
    display: flex;
    flex-direction: column;
    gap: 5px;
    padding-inline-start: 18px;
    border-inline-start: 1px solid #e2e8f0;
}

.student-edit-meta-label {
    color: #64748b;
    font-size: 11px;
}

.student-edit-identity-meta strong {
    color: #0f766e;
    font-size: 14px;
    letter-spacing: .04em;
}

.student-edit-section {
    padding: 22px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgb(15 23 42 / 3%);
}

.student-edit-section-header {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 23px;
    padding-bottom: 17px;
    border-bottom: 1px solid #edf2f7;
}

.student-edit-section-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    border-radius: 11px;
    background: #f0fdfa;
    color: #0f766e;
}

.student-edit-section-header h2 {
    margin: 0;
    color: #0f172a;
    font-size: 15px;
    font-weight: 750;
}

.student-edit-section-header p {
    margin: 5px 0 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

.student-edit-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px 20px;
}

.student-edit-label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.student-edit-label span {
    color: #dc2626;
}

.student-edit-input {
    display: block;
    width: 100%;
    min-height: 43px;
    padding: 10px 12px;
    border: 1px solid #dbe3eb;
    border-radius: 9px;
    background: #fff;
    color: #0f172a;
    font-size: 13px;
    outline: none;
    transition: border-color .16s ease, box-shadow .16s ease;
}

textarea.student-edit-input {
    min-height: 90px;
    resize: vertical;
    line-height: 1.8;
}

.student-edit-input:focus {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgb(13 148 136 / 11%);
}

.student-edit-readonly {
    background: #f8fafc;
    color: #64748b;
    cursor: not-allowed;
}

.student-edit-hint {
    margin-top: 6px;
    color: #94a3b8;
    font-size: 11px;
    line-height: 1.7;
}

.student-edit-error {
    margin-top: 6px;
    color: #dc2626;
    font-size: 12px;
}

.student-edit-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 11px;
    font-size: 13px;
}

.student-edit-alert-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.student-edit-alert p {
    margin-top: 4px;
    font-size: 12px;
}

.student-edit-photo-layout {
    display: flex;
    align-items: center;
    gap: 20px;
}

.student-edit-current-photo {
    width: 92px;
    height: 92px;
    border: 1px solid #e2e8f0;
}

.student-edit-actions {
    position: sticky;
    bottom: 12px;
    z-index: 10;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 13px;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    background: rgb(255 255 255 / 96%);
    box-shadow: 0 8px 25px rgb(15 23 42 / 8%);
    backdrop-filter: blur(10px);
}

.student-edit-cancel,
.student-edit-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 0 19px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: .18s ease;
}

.student-edit-cancel {
    border: 1px solid #dbe3eb;
    background: #fff;
    color: #475569;
}

.student-edit-submit {
    border: 1px solid #0d9488;
    background: #0d9488;
    color: #fff;
    cursor: pointer;
}

.student-edit-submit:hover {
    border-color: #115e59;
    background: #115e59;
}

.student-edit-page .rotate-90 {
    transform: rotate(90deg);
}

/* Dark mode */
.dark .student-edit-page {
    color: #e2e8f0;
}

.dark .student-edit-identity,
.dark .student-edit-section {
    border-color: #334155;
    background: #1e293b;
}

.dark .student-edit-identity-meta {
    border-color: #334155;
}

.dark .student-edit-section-header {
    border-color: #334155;
}

.dark .student-edit-section-header h2 {
    color: #f8fafc;
}

.dark .student-edit-section-header p,
.dark .student-edit-meta-label {
    color: #94a3b8;
}

.dark .student-edit-label {
    color: #cbd5e1;
}

.dark .student-edit-input {
    border-color: #475569;
    background: #0f172a;
    color: #f1f5f9;
}

.dark .student-edit-readonly {
    background: #334155;
    color: #cbd5e1;
}

.dark .student-edit-back,
.dark .student-edit-cancel {
    border-color: #475569;
    background: #1e293b;
    color: #e2e8f0;
}

.dark .student-edit-back:hover,
.dark .student-edit-cancel:hover {
    border-color: #0d9488;
    background: #134e4a;
}

.dark .student-edit-actions {
    border-color: #334155;
    background: rgb(30 41 59 / 96%);
}

.dark .student-edit-section-icon,
.dark .student-edit-avatar,
.dark .student-edit-current-photo {
    background: #134e4a;
    color: #99f6e4;
}

@media (max-width: 767px) {
    .student-edit-header {
        align-items: stretch;
    }

    .student-edit-back {
        align-self: flex-start;
    }

    .student-edit-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .student-edit-section {
        padding: 17px;
    }

    .student-edit-identity {
        flex-wrap: wrap;
        padding: 15px;
    }

    .student-edit-identity-meta {
        width: 100%;
        padding: 10px 0 0;
        border-inline-start: 0;
        border-top: 1px solid #e2e8f0;
    }

    .student-edit-photo-layout {
        align-items: flex-start;
        flex-direction: column;
    }

    .student-edit-actions {
        bottom: 6px;
    }

    .student-edit-cancel,
    .student-edit-submit {
        flex: 1;
        padding-inline: 10px;
    }

    .dark .student-edit-identity-meta {
        border-color: #334155;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const programSelect = document.getElementById('program_id');
    const batchSelect = document.getElementById('batch_id');

    if (!programSelect || !batchSelect) {
        return;
    }

    const originalOptions = Array.from(batchSelect.options).map(option => ({
        value: option.value,
        text: option.textContent,
        program: option.dataset.program || '',
    }));

    function filterBatches() {
        const selectedProgram = programSelect.value;
        const currentValue = batchSelect.value;

        batchSelect.innerHTML = '';

        originalOptions.forEach(option => {
            if (option.value === '' || option.program === selectedProgram) {
                const element = document.createElement('option');

                element.value = option.value;
                element.textContent = option.text;

                if (option.program) {
                    element.dataset.program = option.program;
                }

                batchSelect.appendChild(element);
            }
        });

        const matchingOption = Array.from(batchSelect.options)
            .find(option => option.value === currentValue);

        batchSelect.value = matchingOption ? currentValue : '';
    }

    programSelect.addEventListener('change', filterBatches);

    filterBatches();
});
</script>

@endsection
