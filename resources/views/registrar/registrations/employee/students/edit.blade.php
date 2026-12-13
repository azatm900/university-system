@extends('layouts.app')

@section('title', 'تعديل بيانات الطالب')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                تعديل بيانات الطالب
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                تحديث البيانات الشخصية وبيانات الاتصال دون تغيير البرنامج أو الرسوم.
            </p>
        </div>

        <a href="{{ route('registrar.employee.students.show', $student) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
            <i class="fas fa-arrow-right"></i>
            العودة إلى ملف الطالب
        </a>
    </div>

    {{-- Student Identity --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                <i class="fas fa-user-graduate"></i>
            </div>

            <div class="flex-1">
                <h2 class="font-bold text-slate-800 dark:text-white">
                    {{ $student->full_name }}
                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    الرقم الجامعي:
                    <span class="font-semibold text-indigo-600 dark:text-indigo-300">
                        {{ $student->student_number }}
                    </span>
                </p>
            </div>

            <div class="text-sm text-slate-500 dark:text-slate-400">
                {{ $student->program?->name ?? 'البرنامج غير محدد' }}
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
          action="{{ route('registrar.employee.students.update', $student) }}"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Personal Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
            <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 dark:text-white">البيانات الشخصية</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تحديث المعلومات الأساسية للطالب</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        الاسم الكامل <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="full_name" required
                           value="{{ old('full_name', $student->full_name) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        البريد الإلكتروني
                    </label>
                    <input type="email" name="email"
                           value="{{ old('email', $student->email) }}"
                           dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        الرقم الوطني
                    </label>
                    <input type="text" name="national_id"
                           value="{{ old('national_id', $student->national_id) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        تاريخ الميلاد <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_of_birth" required
                           max="{{ now()->toDateString() }}"
                           value="{{ old('date_of_birth', $student->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        الجنس <span class="text-red-500">*</span>
                    </label>
                    <select name="gender" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                        <option value="">اختر الجنس</option>
                        <option value="male" @selected(old('gender', $student->gender) === 'male')>ذكر</option>
                        <option value="female" @selected(old('gender', $student->gender) === 'female')>أنثى</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        رقم الهاتف <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="phone" required
                           value="{{ old('phone', $student->phone) }}"
                           dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>
            </div>
        </div>

        {{-- Family Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
            <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 dark:text-white">بيانات الأسرة</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">معلومات ولي الأمر والأم</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        اسم ولي الأمر
                    </label>
                    <input type="text" name="next_of_kin_name"
                           value="{{ old('next_of_kin_name', $student->next_of_kin_name) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        هاتف ولي الأمر
                    </label>
                    <input type="tel" name="next_of_kin_phone"
                           value="{{ old('next_of_kin_phone', $student->next_of_kin_phone) }}"
                           dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        اسم الأم
                    </label>
                    <input type="text" name="mother_name"
                           value="{{ old('mother_name', $student->mother_name) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        هاتف الأم
                    </label>
                    <input type="tel" name="mother_phone"
                           value="{{ old('mother_phone', $student->mother_phone) }}"
                           dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-left text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>
            </div>
        </div>

        {{-- Address Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
            <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 dark:text-white">العنوان</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تحديث بيانات السكن</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">الولاية</label>
                    <input type="text" name="state"
                           value="{{ old('state', $student->state) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">المحلية</label>
                    <input type="text" name="district"
                           value="{{ old('district', $student->district) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">الحي / المربع</label>
                    <input type="text" name="block"
                           value="{{ old('block', $student->block) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">العنوان بالتفصيل</label>
                    <textarea name="address" rows="3"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">{{ old('address', $student->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Additional Academic Details --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-7">
            <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 dark:text-white">معلومات إضافية</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">بيانات الشهادة والملاحظات الأكاديمية</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">المهنة</label>
                    <input type="text" name="occupation"
                           value="{{ old('occupation', $student->occupation) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">تاريخ التعيين</label>
                    <input type="date" name="appointment_date"
                           value="{{ old('appointment_date', $student->appointment_date ? \Illuminate\Support\Carbon::parse($student->appointment_date)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">نوع الشهادة</label>
                    <input type="text" name="certificate_type"
                           value="{{ old('certificate_type', $student->certificate_type) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">تاريخ الشهادة</label>
                    <input type="date" name="certificate_date"
                           value="{{ old('certificate_date', $student->certificate_date ? \Illuminate\Support\Carbon::parse($student->certificate_date)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">نتيجة الشهادة</label>
                    <input type="text" name="certificate_score"
                           value="{{ old('certificate_score', $student->certificate_score) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">ملاحظات أكاديمية</label>
                    <textarea name="academic_notes" rows="4"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900">{{ old('academic_notes', $student->academic_notes) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Protected Information Notice --}}
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/50 dark:bg-amber-900/20">
            <div class="flex items-start gap-3">
                <i class="fas fa-lock mt-0.5 text-amber-600 dark:text-amber-300"></i>
                <div>
                    <p class="text-sm font-bold text-amber-800 dark:text-amber-200">
                        بيانات إدارية ومالية محمية
                    </p>
                    <p class="mt-1 text-xs leading-6 text-amber-700 dark:text-amber-300">
                        البرنامج الأكاديمي والدفعة والرسوم والحالة المالية وحالة الطالب لا يمكن تعديلها من هذه الشاشة. تتم إدارة هذه البيانات من الجهات المخولة.
                    </p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('registrar.employee.students.show', $student) }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                إلغاء
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <i class="fas fa-save"></i>
                حفظ التعديلات
            </button>
        </div>
    </form>
</div>
@endsection
