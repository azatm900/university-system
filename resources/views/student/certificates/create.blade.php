@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'New Certificate Request' : 'طلب شهادة جديد')

@section('content')
    @php
        $isEn = app()->getLocale() === 'en';

        $typeLabels = [
            'graduation_certificate' => $isEn ? 'Graduation Certificate' : 'شهادة التخرج',
            'enrollment_letter' => $isEn ? 'Enrollment Letter' : 'إفادة قيد دراسي',
            'graduation_letter' => $isEn ? 'Graduation Letter' : 'إفادة تخرج',
            'transcript' => $isEn ? 'Academic Transcript' : 'كشف الدرجات',
            'success_letter' => $isEn ? 'Success Letter' : 'إفادة نجاح',
        ];

        $oldLanguage = old('certificate_language', 'both');
    @endphp

    <div class="container mx-auto px-4 py-6"
         dir="{{ $isEn ? 'ltr' : 'rtl' }}">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text)">
                    {{ $isEn ? 'New Certificate Request' : 'تقديم طلب شهادة جديد' }}
                </h1>

                <p class="mt-1 text-sm" style="color: var(--text-muted)">
                    {{ $isEn
                        ? 'Complete the form and attach the required documents.'
                        : 'أكمل البيانات التالية وأرفق المستندات المطلوبة.' }}
                </p>
            </div>

            <a href="{{ route('student.certificates.index') }}"
               class="rounded-lg border px-4 py-2 text-sm"
               style="border-color: var(--border); color: var(--text)">
                {{ $isEn ? 'Back to My Requests' : 'العودة إلى طلباتي' }}
            </a>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl border p-4"
                 style="border-color: var(--border); background: var(--surface); color: var(--text)">
                <div class="mb-2 flex items-center gap-2 font-semibold">
                    <x-icon name="alert-circle" :size="18" />
                    {{ $isEn ? 'Please correct the following errors:' : 'يرجى مراجعة الأخطاء التالية:' }}
                </div>

                @foreach($errors->all() as $error)
                    <p class="mt-1 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <x-card>
            <h2 class="mb-4 font-semibold" style="color: var(--text)">
                {{ $isEn ? 'Student Information' : 'بيانات الطالب' }}
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Student Name' : 'اسم الطالب' }}
                    </p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ auth()->user()?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Student Number' : 'الرقم الجامعي' }}
                    </p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ $student->student_number ?? '—' }}
                    </p>
                </div>
            </div>
        </x-card>

        <div class="mt-6">
            <x-card>
                <h2 class="mb-5 font-semibold" style="color: var(--text)">
                    {{ $isEn ? 'Request Details' : 'تفاصيل الطلب' }}
                </h2>

                @if(empty($types))
                    <div class="rounded-xl border p-5 text-center"
                         style="border-color: var(--border); background: var(--surface)">
                        <x-icon name="info" :size="30" />

                        <p class="mt-3 font-semibold" style="color: var(--text)">
                            {{ $isEn
                                ? 'No certificate types are currently available.'
                                : 'لا توجد أنواع شهادات متاحة لحالتك الأكاديمية حالياً.' }}
                        </p>

                        <p class="mt-2 text-sm" style="color: var(--text-muted)">
                            {{ $isEn
                                ? 'Please contact the relevant university department for assistance.'
                                : 'يرجى التواصل مع الوحدة المختصة بالجامعة للاستفسار.' }}
                        </p>
                    </div>
                @else
                    <form method="POST"
                          action="{{ route('student.certificates.store') }}"
                          enctype="multipart/form-data"
                          class="space-y-5">
                        @csrf

                        {{-- Certificate Type --}}
                        <div>
                            <label for="certificate_type"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Certificate Type' : 'نوع الشهادة أو الإفادة' }}
                                <span class="text-red-600">*</span>
                            </label>

                            <select id="certificate_type"
                                    name="certificate_type"
                                    required
                                    class="w-full rounded-lg border px-3 py-2.5"
                                    style="border-color: var(--border); background: var(--surface); color: var(--text)">
                                <option value="">
                                    {{ $isEn ? 'Select certificate type' : 'اختر نوع الشهادة' }}
                                </option>

                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}"
                                        @selected(old('certificate_type') === $key)>
                                        {{ $typeLabels[$key] ?? $label }}
                                    </option>
                                @endforeach
                            </select>

                            @error('certificate_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Graduation Certificate Subtype --}}
                        <div id="graduation-subtype-wrapper"
                             class="{{ old('certificate_type') === 'graduation_certificate' ? '' : 'hidden' }}">
                            <label for="graduation_certificate_type"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Graduation Certificate Type' : 'نوع شهادة التخرج' }}
                                <span class="text-red-600">*</span>
                            </label>

                            <select id="graduation_certificate_type"
                                    name="graduation_certificate_type"
                                    class="w-full rounded-lg border px-3 py-2.5"
                                    style="border-color: var(--border); background: var(--surface); color: var(--text)">
                                <option value="">
                                    {{ $isEn ? 'Select certificate subtype' : 'اختر نوع شهادة التخرج' }}
                                </option>
                                <option value="completion"
                                    @selected(old('graduation_certificate_type') === 'completion')>
                                    {{ $isEn ? 'Graduation Completion Certificate' : 'شهادة إكمال التخرج' }}
                                </option>
                                <option value="details"
                                    @selected(old('graduation_certificate_type') === 'details')>
                                    {{ $isEn ? 'Graduation Details Certificate' : 'شهادة تفاصيل التخرج' }}
                                </option>
                            </select>

                            @error('graduation_certificate_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Certificate Language --}}
                        <div>
                            <label for="certificate_language"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Certificate Language' : 'لغة الشهادة أو الإفادة' }}
                                <span class="text-red-600">*</span>
                            </label>

                            <select id="certificate_language"
                                    name="certificate_language"
                                    required
                                    class="w-full rounded-lg border px-3 py-2.5"
                                    style="border-color: var(--border); background: var(--surface); color: var(--text)">
                                <option value="ar" @selected($oldLanguage === 'ar')>
                                    {{ $isEn ? 'Arabic only' : 'العربية فقط' }}
                                </option>
                                <option value="en" @selected($oldLanguage === 'en')>
                                    {{ $isEn ? 'English only' : 'الإنجليزية فقط' }}
                                </option>
                                <option value="both" @selected($oldLanguage === 'both')>
                                    {{ $isEn ? 'Both languages' : 'اللغتان العربية والإنجليزية' }}
                                </option>
                            </select>

                            @error('certificate_language')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- English Name --}}
                        <div id="english-name-wrapper"
                             class="{{ in_array($oldLanguage, ['en', 'both'], true) ? '' : 'hidden' }}">
                            <h3 class="mb-3 text-sm font-semibold" style="color: var(--text)">
                                {{ $isEn ? 'English Name (As in Official Documents)' : 'الاسم باللغة الإنجليزية (كما في المستندات الرسمية)' }}
                            </h3>

                            <p class="mb-3 text-xs" style="color: var(--text-muted)">
                                {{ $isEn
                                    ? 'Enter your four English names accurately.'
                                    : 'أدخل أسماءك الإنجليزية الأربعة بدقة.' }}
                            </p>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach([
                                    'english_first_name' => $isEn ? 'First Name' : 'الاسم الأول',
                                    'english_second_name' => $isEn ? 'Second Name' : 'الاسم الثاني',
                                    'english_third_name' => $isEn ? 'Third Name' : 'الاسم الثالث',
                                    'english_fourth_name' => $isEn ? 'Fourth Name' : 'الاسم الرابع',
                                ] as $field => $label)
                                    <div>
                                        <label for="{{ $field }}"
                                               class="mb-2 block text-sm font-medium"
                                               style="color: var(--text)">
                                            {{ $label }}
                                            <span class="text-red-600">*</span>
                                        </label>

                                        <input type="text"
                                               id="{{ $field }}"
                                               name="{{ $field }}"
                                               value="{{ old($field) }}"
                                               maxlength="100"
                                               dir="ltr"
                                               autocomplete="off"
                                               class="w-full rounded-lg border px-3 py-2.5"
                                               style="border-color: var(--border); background: var(--surface); color: var(--text)">

                                        @error($field)
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Quantities --}}
                        <div>
                            <h3 class="mb-3 text-sm font-semibold" style="color: var(--text)">
                                {{ $isEn ? 'Number of Copies' : 'عدد النسخ المطلوبة' }}
                            </h3>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div id="quantity-ar-wrapper">
                                    <label for="quantity_ar"
                                           class="mb-2 block text-sm font-medium"
                                           style="color: var(--text)">
                                        {{ $isEn ? 'Arabic Copies' : 'النسخ باللغة العربية' }}
                                        <span class="text-red-600">*</span>
                                    </label>

                                    <input type="number"
                                           id="quantity_ar"
                                           name="quantity_ar"
                                           min="1"
                                           max="100"
                                           value="{{ old('quantity_ar', 1) }}"
                                           class="w-full rounded-lg border px-3 py-2.5"
                                           style="border-color: var(--border); background: var(--surface); color: var(--text)">

                                    @error('quantity_ar')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div id="quantity-en-wrapper">
                                    <label for="quantity_en"
                                           class="mb-2 block text-sm font-medium"
                                           style="color: var(--text)">
                                        {{ $isEn ? 'English Copies' : 'النسخ باللغة الإنجليزية' }}
                                        <span class="text-red-600">*</span>
                                    </label>

                                    <input type="number"
                                           id="quantity_en"
                                           name="quantity_en"
                                           min="1"
                                           max="100"
                                           value="{{ old('quantity_en', 1) }}"
                                           class="w-full rounded-lg border px-3 py-2.5"
                                           style="border-color: var(--border); background: var(--surface); color: var(--text)">

                                    @error('quantity_en')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <p class="mt-2 text-xs" style="color: var(--text-muted)">
                                {{ $isEn
                                    ? 'At least one copy is required for each selected language. Maximum 100 copies per language.'
                                    : 'يجب طلب نسخة واحدة على الأقل لكل لغة مختارة، والحد الأقصى 100 نسخة لكل لغة.' }}
                            </p>
                        </div>

                        {{-- Payment Notice --}}
                        <div>
                            <label for="payment_notice"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Payment Notice' : 'إشعار الدفع' }}
                                <span class="text-red-600">*</span>
                            </label>

                            <input type="file"
                                   id="payment_notice"
                                   name="payment_notice"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required
                                   class="w-full rounded-lg border p-2 text-sm"
                                   style="border-color: var(--border); background: var(--surface); color: var(--text)">

                            <p class="mt-1 text-xs" style="color: var(--text-muted)">
                                {{ $isEn
                                    ? 'Accepted formats: PDF, JPG, JPEG, PNG. Maximum size: 5 MB.'
                                    : 'الصيغ المقبولة: PDF وJPG وJPEG وPNG. الحد الأقصى للحجم 5 ميجابايت.' }}
                            </p>

                            @error('payment_notice')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Identity Document --}}
                        <div>
                            <label for="identity_document"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Identity Document' : 'مستند إثبات الهوية' }}
                                <span class="text-red-600">*</span>
                            </label>

                            <input type="file"
                                   id="identity_document"
                                   name="identity_document"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required
                                   class="w-full rounded-lg border p-2 text-sm"
                                   style="border-color: var(--border); background: var(--surface); color: var(--text)">

                            <p class="mt-1 text-xs" style="color: var(--text-muted)">
                                {{ $isEn
                                    ? 'Attach a clear copy of your identity document. PDF, JPG, JPEG or PNG, maximum 5 MB.'
                                    : 'أرفق صورة واضحة من مستند الهوية. الصيغ المقبولة PDF وJPG وJPEG وPNG، بحد أقصى 5 ميجابايت.' }}
                            </p>

                            @error('identity_document')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Student Notes --}}
                        <div>
                            <label for="student_notes"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                {{ $isEn ? 'Additional Notes (Optional)' : 'ملاحظات إضافية (اختياري)' }}
                            </label>

                            <textarea id="student_notes"
                                      name="student_notes"
                                      rows="4"
                                      maxlength="2000"
                                      class="w-full rounded-lg border px-3 py-2.5"
                                      style="border-color: var(--border); background: var(--surface); color: var(--text)"
                                      placeholder="{{ $isEn ? 'Write any additional information...' : 'اكتب أي معلومات إضافية...' }}">{{ old('student_notes') }}</textarea>

                            @error('student_notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Important Notice --}}
                        <div class="rounded-lg border p-4 text-sm"
                             style="border-color: var(--border); background: var(--surface); color: var(--text-muted)">
                            <div class="flex items-start gap-2">
                                <x-icon name="info" :size="19" />
                                <p>
                                    {{ $isEn
                                        ? 'Your request will be submitted for review. Make sure the payment notice and identity document are clear and correct. Submitting a request does not mean the certificate has been approved or issued.'
                                        : 'سيتم إرسال طلبك للمراجعة. تأكد من وضوح وصحة إشعار الدفع ومستند الهوية. تقديم الطلب لا يعني الموافقة عليه أو إصدار الشهادة.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <button type="submit"
                                    class="rounded-lg px-5 py-2.5 text-sm font-medium"
                                    style="background: var(--primary); color: white">
                                {{ $isEn ? 'Submit Certificate Request' : 'إرسال طلب الشهادة' }}
                            </button>

                            <a href="{{ route('student.certificates.index') }}"
                               class="rounded-lg border px-5 py-2.5 text-sm"
                               style="border-color: var(--border); color: var(--text)">
                                {{ $isEn ? 'Cancel' : 'إلغاء' }}
                            </a>
                        </div>
                    </form>
                @endif
            </x-card>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const languageSelect = document.getElementById('certificate_language');
            const certificateType = document.getElementById('certificate_type');
            const graduationSubtype = document.getElementById('graduation_certificate_type');

            const englishNameWrapper = document.getElementById('english-name-wrapper');
            const arabicQuantityWrapper = document.getElementById('quantity-ar-wrapper');
            const englishQuantityWrapper = document.getElementById('quantity-en-wrapper');
            const graduationSubtypeWrapper = document.getElementById('graduation-subtype-wrapper');

            const englishNameFields = [
                'english_first_name',
                'english_second_name',
                'english_third_name',
                'english_fourth_name'
            ].map(id => document.getElementById(id));

            const arabicQuantity = document.getElementById('quantity_ar');
            const englishQuantity = document.getElementById('quantity_en');

            function updateLanguageFields() {
                const language = languageSelect.value;
                const showArabic = language === 'ar' || language === 'both';
                const showEnglish = language === 'en' || language === 'both';

                arabicQuantityWrapper.classList.toggle('hidden', !showArabic);
                englishQuantityWrapper.classList.toggle('hidden', !showEnglish);
                englishNameWrapper.classList.toggle('hidden', !showEnglish);

                arabicQuantity.required = showArabic;
                englishQuantity.required = showEnglish;

                arabicQuantity.disabled = !showArabic;
                englishQuantity.disabled = !showEnglish;

                englishNameFields.forEach(field => {
                    field.required = showEnglish;
                    field.disabled = !showEnglish;
                });
            }

            function updateGraduationSubtype() {
                const isGraduation = certificateType.value === 'graduation_certificate';

                graduationSubtypeWrapper.classList.toggle('hidden', !isGraduation);
                graduationSubtype.required = isGraduation;
                graduationSubtype.disabled = !isGraduation;

                if (!isGraduation) {
                    graduationSubtype.value = '';
                }
            }

            languageSelect.addEventListener('change', updateLanguageFields);
            certificateType.addEventListener('change', updateGraduationSubtype);

            updateLanguageFields();
            updateGraduationSubtype();
        });
    </script>
@endsection
