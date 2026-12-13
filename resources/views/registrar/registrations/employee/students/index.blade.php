@extends('layouts.app')

@section('title', 'طلاب المسجل')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                ملفات الطلاب
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                البحث عن ملفات الطلاب ومراجعة بياناتهم وتحديث المعلومات التشغيلية.
            </p>
        </div>

        <a href="{{ route('registrar.employee.students.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            <i class="fas fa-user-plus"></i>
            تسجيل طالب جديد
        </a>
    </div>

    {{-- Search --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <form method="GET"
              action="{{ route('registrar.employee.students.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                    <i class="fas fa-search"></i>
                </span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="ابحث بالاسم أو الرقم الجامعي أو الرقم الوطني..."
                    class="w-full rounded-xl border border-slate-300 bg-white py-3 pr-11 pl-4 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:focus:ring-indigo-900"
                >
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:flex-none">
                    <i class="fas fa-search"></i>
                    بحث
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('registrar.employee.students.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700">
                        مسح
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700">
            <div>
                <h2 class="font-bold text-slate-800 dark:text-white">
                    سجل الطلاب
                </h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ $students->total() }} طالب
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">
                <i class="fas fa-folder-open"></i>
                ملفات الطلاب
            </span>
        </div>

        @if($students->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-right text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-4">الطالب</th>
                            <th class="px-5 py-4">الرقم الجامعي</th>
                            <th class="px-5 py-4">البرنامج</th>
                            <th class="px-5 py-4">رقم الهاتف</th>
                            <th class="px-5 py-4">حالة الطالب</th>
                            <th class="px-5 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($students as $student)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-700/30">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-800 dark:text-white">
                                                {{ $student->full_name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {{ $student->email ?: 'لا يوجد بريد إلكتروني' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">
                                        {{ $student->student_number }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="text-slate-600 dark:text-slate-300">
                                        {{ $student->program?->name ?? 'غير محدد' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="text-slate-600 dark:text-slate-300" dir="ltr">
                                        {{ $student->phone ?: '—' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if($student->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            نشط
                                        </span>
                                    @elseif($student->status === 'suspended')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            موقوف
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                            {{ $student->status ?: 'غير محدد' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('registrar.employee.students.show', $student) }}"
                                           title="عرض الملف"
                                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 transition hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('registrar.employee.students.edit', $student) }}"
                                           title="تعديل البيانات"
                                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 transition hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
                {{ $students->links() }}
            </div>
        @else
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-700">
                    <i class="fas fa-folder-open text-2xl"></i>
                </div>

                <h3 class="mt-4 font-bold text-slate-700 dark:text-white">
                    لا توجد ملفات طلاب
                </h3>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    لم يتم العثور على طلاب مطابقين لعملية البحث.
                </p>

                @if(!request()->filled('search'))
                    <a href="{{ route('registrar.employee.students.create') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        <i class="fas fa-user-plus"></i>
                        تسجيل طالب جديد
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
