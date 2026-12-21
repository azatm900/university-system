@extends('layouts.app')

@section('title', app()->getLocale() === 'ar'
    ? 'طلبات استبدال البطاقات الجامعية'
    : 'ID Card Replacement Requests')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';

    $statusLabels = [
        'pending' => $isArabic ? 'قيد المراجعة' : 'Pending',
        'approved' => $isArabic ? 'معتمد' : 'Approved',
        'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
    ];

    $statusColors = [
        'pending' => '#d97706',
        'approved' => '#16a34a',
        'rejected' => '#dc2626',
    ];

    $reasonLabels = [
        'lost' => $isArabic ? 'بدل فاقد' : 'Lost',
        'damaged' => $isArabic ? 'بدل تالف' : 'Damaged',
    ];
@endphp

<div class="space-y-6" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm"
                 style="color: var(--text-muted)">
                <span>{{ $isArabic ? 'وحدة التسجيل' : 'Registrar' }}</span>
                <span>/</span>
                <span>{{ $isArabic ? 'البطاقات الجامعية' : 'University ID Cards' }}</span>
            </div>

            <h1 class="text-2xl font-bold" style="color: var(--text)">
                {{ $isArabic ? 'طلبات استبدال البطاقات الجامعية' : 'ID Card Replacement Requests' }}
            </h1>

            <p class="mt-2 text-sm" style="color: var(--text-muted)">
                {{ $isArabic
                    ? 'مراجعة ومتابعة طلبات إصدار بدل فاقد أو بدل تالف للبطاقات الجامعية.'
                    : 'Review and manage requests for lost or damaged university ID cards.' }}
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border px-4 py-3"
             style="background: var(--surface); border-color: var(--border)">
            <span class="text-xl">🪪</span>
            <div>
                <p class="text-xs" style="color: var(--text-muted)">
                    {{ $isArabic ? 'إجمالي الطلبات' : 'Total Requests' }}
                </p>
                <p class="text-lg font-bold" style="color: var(--text)">
                    {{ $replacementRequests->total() }}
                </p>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <x-card>
        <div class="mb-4">
            <h2 class="text-base font-bold" style="color: var(--text)">
                {{ $isArabic ? 'تصفية الطلبات' : 'Filter Requests' }}
            </h2>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">
                {{ $isArabic
                    ? 'يمكنك تصفية الطلبات حسب حالتها.'
                    : 'Filter requests by their current status.' }}
            </p>
        </div>

        <form method="GET"
              action="{{ route('registrar.id-card-replacements.index') }}"
              class="flex flex-wrap items-end gap-3">

            <div class="min-w-[220px] flex-1">
                <label for="status" class="mb-2 block text-sm font-medium"
                       style="color: var(--text)">
                    {{ $isArabic ? 'حالة الطلب' : 'Request Status' }}
                </label>

                <select name="status" id="status"
                        class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:ring-2"
                        style="background: var(--surface); color: var(--text); border-color: var(--border)">
                    <option value="">
                        {{ $isArabic ? 'جميع الطلبات' : 'All Requests' }}
                    </option>

                    <option value="pending" @selected(request('status') === 'pending')>
                        {{ $isArabic ? 'قيد المراجعة' : 'Pending' }}
                    </option>

                    <option value="approved" @selected(request('status') === 'approved')>
                        {{ $isArabic ? 'معتمد' : 'Approved' }}
                    </option>

                    <option value="rejected" @selected(request('status') === 'rejected')>
                        {{ $isArabic ? 'مرفوض' : 'Rejected' }}
                    </option>
                </select>
            </div>

            <button type="submit"
                    class="rounded-xl px-6 py-3 text-sm font-semibold transition hover:opacity-90"
                    style="background: var(--primary); color: white">
                {{ $isArabic ? 'تطبيق الفلتر' : 'Apply Filter' }}
            </button>

            @if(request()->filled('status'))
                <a href="{{ route('registrar.id-card-replacements.index') }}"
                   class="rounded-xl border px-6 py-3 text-sm font-semibold transition hover:opacity-80"
                   style="border-color: var(--border); color: var(--text)">
                    {{ $isArabic ? 'إعادة ضبط' : 'Reset' }}
                </a>
            @endif
        </form>
    </x-card>

    {{-- Requests Table --}}
    <x-card>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold" style="color: var(--text)">
                    {{ $isArabic ? 'سجل طلبات الاستبدال' : 'Replacement Requests' }}
                </h2>
                <p class="mt-1 text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'قائمة الطلبات المقدمة من الطلاب.' : 'List of requests submitted by students.' }}
                </p>
            </div>

            <span class="rounded-lg px-3 py-2 text-sm font-semibold"
                  style="background: var(--surface); color: var(--text-muted)">
                {{ $replacementRequests->total() }}
                {{ $isArabic ? 'طلب' : 'Requests' }}
            </span>
        </div>

        @if($replacementRequests->isEmpty())
            <div class="rounded-2xl border border-dashed px-4 py-14 text-center"
                 style="border-color: var(--border); background: var(--surface)">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl text-3xl"
                     style="background: var(--border)">
                    🪪
                </div>

                <h3 class="text-base font-bold" style="color: var(--text)">
                    {{ $isArabic ? 'لا توجد طلبات لعرضها' : 'No Requests Found' }}
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6"
                   style="color: var(--text-muted)">
                    {{ $isArabic
                        ? 'ستظهر هنا طلبات استبدال البطاقات الجامعية عند تقديمها.'
                        : 'University ID card replacement requests will appear here when submitted.' }}
                </p>

                @if(request()->filled('status'))
                    <a href="{{ route('registrar.id-card-replacements.index') }}"
                       class="mt-5 inline-flex rounded-xl px-5 py-2.5 text-sm font-semibold"
                       style="background: var(--primary); color: white">
                        {{ $isArabic ? 'عرض جميع الطلبات' : 'View All Requests' }}
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border"
                 style="border-color: var(--border)">
                <table class="w-full min-w-[900px] text-sm {{ $isArabic ? 'text-right' : 'text-left' }}">
                    <thead>
                        <tr style="background: var(--surface); color: var(--text-muted)">
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'الطالب' : 'Student' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'الرقم الجامعي' : 'Student Number' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'نوع الطلب' : 'Request Type' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'الفصل الدراسي' : 'Semester' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'تاريخ الطلب' : 'Request Date' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'الحالة' : 'Status' }}
                            </th>
                            <th class="px-4 py-4 font-semibold">
                                {{ $isArabic ? 'التفاصيل' : 'Details' }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($replacementRequests as $replacementRequest)
                            @php
                                $student = $replacementRequest->student;
                                $statusColor = $statusColors[$replacementRequest->status] ?? '#64748b';
                            @endphp

                            <tr class="border-t transition hover:bg-[var(--surface)]"
                                style="border-color: var(--border); color: var(--text)">

                                <td class="px-4 py-4">
                                    <div class="font-semibold">
                                        {{ $student?->display_name ?? '—' }}
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <span class="font-medium" dir="ltr">
                                        {{ $student?->student_number ?? '—' }}
                                    </span>
                                </td>

                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-lg px-3 py-1.5 text-xs font-semibold"
                                          style="background: var(--surface); color: var(--text)">
                                        {{ $reasonLabels[$replacementRequest->reason] ?? $replacementRequest->reason }}
                                    </span>
                                </td>

                                <td class="px-4 py-4">
                                    {{ $replacementRequest->studentIdCard?->semester?->name
                                        ?? $replacementRequest->studentIdCard?->semester?->code
                                        ?? '—' }}
                                </td>

                                <td class="px-4 py-4" dir="ltr">
                                    {{ $replacementRequest->created_at?->format('Y-m-d') ?? '—' }}
                                </td>

                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold"
                                          style="background: color-mix(in srgb, {{ $statusColor }} 12%, transparent); color: {{ $statusColor }}">
                                        <span class="h-1.5 w-1.5 rounded-full"
                                              style="background: {{ $statusColor }}"></span>
                                        {{ $statusLabels[$replacementRequest->status] ?? $replacementRequest->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-4">
                                    <a href="{{ route('registrar.id-card-replacements.show', $replacementRequest) }}"
                                       class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold transition hover:opacity-80"
                                       style="border-color: var(--border); color: var(--text)">
                                        <span>{{ $isArabic ? 'عرض التفاصيل' : 'View Details' }}</span>
                                        <span aria-hidden="true">{{ $isArabic ? '←' : '→' }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $replacementRequests->links() }}
            </div>
        @endif
    </x-card>

</div>
@endsection
