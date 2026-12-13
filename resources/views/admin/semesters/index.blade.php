
@extends('layouts.app')

@section('title', 'إدارة الفصول الدراسية')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                إدارة الفصول الدراسية
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                إنشاء الفصول الدراسية وتحديد الفصل النشط لإصدار البطاقات الجامعية.
            </p>
        </div>

        <a href="{{ route('admin.semesters.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
            <x-icon name="plus" :size="17" />
            <span>إضافة فصل دراسي</span>
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Semesters Table --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <div>
                <h2 class="font-bold text-slate-800">الفصول الدراسية</h2>
                <p class="text-xs text-slate-500 mt-1">
                    جميع الفصول الحالية والسابقة.
                </p>
            </div>

            <span class="text-xs font-medium text-slate-500">
                إجمالي النتائج: {{ $semesters->total() }}
            </span>
        </div>

        @if($semesters->isEmpty())
            <div class="px-5 py-14 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <x-icon name="calendar" :size="25" />
                </div>
                <h3 class="font-bold text-slate-700">لا توجد فصول دراسية</h3>
                <p class="mt-1 text-sm text-slate-500">
                    أضف الفصل الدراسي الحالي للبدء في إصدار البطاقات الجامعية.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">الفصل الدراسي</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">تاريخ البداية</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">تاريخ النهاية</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">فترة التسجيل</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">الحالة</th>
                            <th class="px-5 py-4 font-semibold whitespace-nowrap">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($semesters as $semester)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-800">
                                        {{ $semester->name }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1" dir="ltr">
                                        {{ $semester->code }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $semester->start_date?->format('Y-m-d') }}
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $semester->end_date?->format('Y-m-d') }}
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    @if($semester->registration_start || $semester->registration_end)
                                        <div>{{ $semester->registration_start?->format('Y-m-d') ?? '—' }}</div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            إلى {{ $semester->registration_end?->format('Y-m-d') ?? '—' }}
                                        </div>
                                    @else
                                        <span class="text-slate-400">غير محددة</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($semester->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            نشط
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            غير نشط
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.semesters.edit', $semester) }}"
                                           class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                            <x-icon name="edit-2" :size="14" />
                                            تعديل
                                        </a>

                                        @unless($semester->is_active)
                                            <form method="POST"
                                                  action="{{ route('admin.semesters.activate', $semester) }}"
                                                  onsubmit="return confirm('هل أنت متأكد من تفعيل هذا الفصل الدراسي؟ سيتم إلغاء تفعيل الفصل الحالي إن وجد.');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                                    <x-icon name="check-circle" :size="14" />
                                                    تفعيل
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100">
                {{ $semesters->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
