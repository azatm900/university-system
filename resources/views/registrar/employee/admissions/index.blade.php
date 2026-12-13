
@extends('layouts.app')

@section('title', 'طلبات التقديم الإلكتروني')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">
                طلبات التقديم الإلكتروني
            </h1>
            <p class="text-sm text-slate-500 mt-2">
                عرض ومراجعة طلبات الالتحاق بالجامعة.
            </p>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <span class="w-2 h-2 rounded-full bg-teal-600"></span>
            وحدة المسجل
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl p-4">
        <form method="GET"
              action="{{ route('registrar.employee.admissions.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="ابحث بالاسم أو البريد أو الهاتف أو الرقم الوطني"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600"
            >

            <select
                name="status"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600"
            >
                <option value="">جميع الحالات</option>
                <option value="pending" @selected(request('status') === 'pending')>قيد المراجعة</option>
                <option value="accepted" @selected(request('status') === 'accepted')>مقبول</option>
                <option value="rejected" @selected(request('status') === 'rejected')>مرفوض</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-teal-700 hover:bg-teal-800 text-white px-4 py-2.5 text-sm font-bold">
                    بحث
                </button>

                <a href="{{ route('registrar.employee.admissions.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50">
                    إعادة ضبط
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">قائمة الطلبات</h2>
            <span class="text-sm text-slate-500">
                إجمالي النتائج: {{ $applications->total() }}
            </span>
        </div>

        @if($applications->isEmpty())
            <div class="py-16 text-center">
                <div class="text-slate-300 mb-3">
                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="font-bold text-slate-600">لا توجد طلبات حالياً</p>
                <p class="text-sm text-slate-400 mt-1">ستظهر طلبات التقديم الجديدة هنا.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">المتقدم</th>
                            <th class="px-5 py-3 font-semibold">البرنامج</th>
                            <th class="px-5 py-3 font-semibold">تاريخ التقديم</th>
                            <th class="px-5 py-3 font-semibold">الحالة</th>
                            <th class="px-5 py-3 font-semibold">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($applications as $application)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-800">
                                        {{ $application->full_name }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $application->phone }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $application->program?->name ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $application->created_at?->format('Y-m-d') }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($application->status === 'pending')
                                        <span class="inline-flex rounded-full bg-amber-50 text-amber-700 px-3 py-1 text-xs font-bold">
                                            قيد المراجعة
                                        </span>
                                    @elseif($application->status === 'accepted')
                                        <span class="inline-flex rounded-full bg-green-50 text-green-700 px-3 py-1 text-xs font-bold">
                                            مقبول
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-50 text-red-700 px-3 py-1 text-xs font-bold">
                                            مرفوض
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('registrar.employee.admissions.show', $application) }}"
                                       class="inline-flex items-center rounded-lg border border-teal-200 text-teal-700 hover:bg-teal-50 px-3 py-2 text-xs font-bold">
                                        عرض التفاصيل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
