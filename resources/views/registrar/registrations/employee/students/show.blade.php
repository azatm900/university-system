@extends('layouts.app')

@section('title', 'ملف الطالب')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('registrar.employee.students.index') }}"
                   class="transition hover:text-indigo-600">ملفات الطلاب</a>
                <i class="fas fa-chevron-left text-xs"></i>
                <span>ملف الطالب</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-slate-800 dark:text-white">
                ملف الطالب
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                عرض البيانات الشخصية والأكاديمية ومعلومات الاتصال.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('registrar.employee.students.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                <i class="fas fa-arrow-right"></i>
                العودة
            </a>

            <a href="{{ route('registrar.employee.students.edit', $student) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                <i class="fas fa-edit"></i>
                تعديل البيانات
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-900/20 dark:text-emerald-300">
            <i class="fas fa-check-circle ml-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Student Summary --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <div class="h-2 bg-indigo-600"></div>

        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-7">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-3xl text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                <i class="fas fa-user-graduate"></i>
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">
                    {{ $student->full_name }}
                </h2>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    الرقم الجامعي:
                    <span class="font-bold text-indigo-600 dark:text-indigo-300">
                        {{ $student->student_number }}
                    </span>
                </p>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    {{ $student->program?->name ?? 'البرنامج غير محدد' }}
                </p>
            </div>

            <div>
                @if($student->status === 'active')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        طالب نشط
                    </span>
                @elseif($student->status === 'suspended')
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        موقوف
                    </span>
                @else
                    <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                        {{ $student->status ?: 'غير محدد' }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Personal Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">البيانات الشخصية</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">المعلومات الأساسية للطالب</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الاسم الكامل</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->full_name ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الرقم الوطني</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->national_id ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">تاريخ الميلاد</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">
                    {{ $student->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الجنس</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">
                    @if($student->gender === 'male')
                        ذكر
                    @elseif($student->gender === 'female')
                        أنثى
                    @else
                        —
                    @endif
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">البريد الإلكتروني</p>
                <p class="mt-1 break-all font-semibold text-slate-800 dark:text-white">
                    {{ $student->email ?: '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">رقم الهاتف</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white" dir="ltr">
                    {{ $student->phone ?: '—' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Academic Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">البيانات الأكاديمية</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">معلومات البرنامج والقيد الأكاديمي</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الرقم الجامعي</p>
                <p class="mt-1 font-bold text-indigo-600 dark:text-indigo-300">{{ $student->student_number ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">البرنامج الأكاديمي</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->program?->name ?? '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">تاريخ الالتحاق</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">
                    {{ $student->enrollment_date ? \Illuminate\Support\Carbon::parse($student->enrollment_date)->format('Y-m-d') : '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">نتيجة الشهادة الثانوية</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->certificate_score ?: '—' }}</p>
            </div>
        </div>
    </div>

    {{-- Family Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">بيانات الأسرة والعنوان</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">معلومات التواصل والعنوان المسجل</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">اسم ولي الأمر</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->next_of_kin_name ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">هاتف ولي الأمر</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white" dir="ltr">{{ $student->next_of_kin_phone ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">اسم الأم</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->mother_name ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">هاتف الأم</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white" dir="ltr">{{ $student->mother_phone ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الولاية</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->state ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">المحلية</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->district ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">الحي / المربع</p>
                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $student->block ?: '—' }}</p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs text-slate-500 dark:text-slate-400">العنوان بالتفصيل</p>
                <p class="mt-1 whitespace-pre-line font-semibold text-slate-800 dark:text-white">{{ $student->address ?: '—' }}</p>
            </div>
        </div>
    </div>

    {{-- Account Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                <i class="fas fa-id-card"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">حساب الطالب الإلكتروني</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">حالة ارتباط الملف بحساب المستخدم</p>
            </div>
        </div>

        @if($student->user)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-semibold text-slate-800 dark:text-white">{{ $student->user->name }}</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $student->user->email }}</p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <i class="fas fa-check-circle"></i>
                    مرتبط بحساب إلكتروني
                </span>
            </div>
        @else
            <div class="flex items-start gap-3 rounded-xl bg-amber-50 p-4 dark:bg-amber-900/20">
                <i class="fas fa-info-circle mt-0.5 text-amber-600 dark:text-amber-300"></i>
                <div>
                    <p class="text-sm font-semibold text-amber-800 dark:text-amber-200">
                        لا يوجد حساب إلكتروني مرتبط حالياً
                    </p>
                    <p class="mt-1 text-xs leading-6 text-amber-700 dark:text-amber-300">
                        يتم إنشاء حساب الطالب وفق الإجراء المالي المعتمد بعد تسجيل أول دفعة.
                    </p>
                </div>
            </div>
        @endif
    </div>

    {{-- Registration Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4 dark:border-slate-700">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">التسجيلات الأكاديمية</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">المقررات المسجل فيها الطالب</p>
            </div>
        </div>

        @if($student->registrations->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-right text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">المقرر</th>
                            <th class="px-4 py-3">الفصل الدراسي</th>
                            <th class="px-4 py-3">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($student->registrations as $registration)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-800 dark:text-white">
                                    {{ $registration->course?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $registration->semester?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $registration->status ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rounded-xl bg-slate-50 px-4 py-8 text-center dark:bg-slate-900/50">
                <i class="fas fa-book-open text-2xl text-slate-300 dark:text-slate-600"></i>
                <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">
                    لا توجد تسجيلات مقررات لهذا الطالب حالياً.
                </p>
            </div>
        @endif
    </div>

</div>
@endsection
