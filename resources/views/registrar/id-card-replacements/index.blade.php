
@extends('layouts.app')

@section('title', 'طلبات استبدال البطاقات الجامعية')

@section('content')
<div class="space-y-6" dir="rtl">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color: var(--text)">
                طلبات استبدال البطاقات الجامعية
            </h1>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">
                مراجعة طلبات إصدار بدل فاقد أو بدل تالف للبطاقات الجامعية.
            </p>
        </div>
    </div>

    <x-card>
        <form method="GET"
              action="{{ route('registrar.id-card-replacements.index') }}"
              class="flex flex-wrap items-end gap-3">

            <div class="min-w-[220px] flex-1">
                <label for="status" class="mb-2 block text-sm font-medium"
                       style="color: var(--text)">
                    حالة الطلب
                </label>

                <select name="status" id="status"
                        class="w-full rounded-lg border px-3 py-2.5 text-sm"
                        style="background: var(--surface); color: var(--text); border-color: var(--border)">
                    <option value="">جميع الطلبات</option>
                    <option value="pending" @selected(request('status') === 'pending')>
                        قيد المراجعة
                    </option>
                    <option value="approved" @selected(request('status') === 'approved')>
                        معتمد
                    </option>
                    <option value="rejected" @selected(request('status') === 'rejected')>
                        مرفوض
                    </option>
                </select>
            </div>

            <button type="submit"
                    class="rounded-lg px-5 py-2.5 text-sm font-semibold"
                    style="background: var(--primary); color: white">
                تطبيق الفلتر
            </button>

            @if(request()->filled('status'))
                <a href="{{ route('registrar.id-card-replacements.index') }}"
                   class="rounded-lg border px-5 py-2.5 text-sm"
                   style="border-color: var(--border); color: var(--text)">
                    إعادة ضبط
                </a>
            @endif
        </form>
    </x-card>

    <x-card>
        <div class="mb-5 flex items-center justify-between gap-3">
            <h2 class="text-lg font-bold" style="color: var(--text)">
                سجل الطلبات
            </h2>

            <span class="text-sm" style="color: var(--text-muted)">
                {{ $replacementRequests->total() }} طلب
            </span>
        </div>

        @if($replacementRequests->isEmpty())
            <div class="rounded-xl border border-dashed px-4 py-12 text-center"
                 style="border-color: var(--border)">
                <div class="mb-3 text-3xl">📋</div>
                <p class="font-semibold" style="color: var(--text)">
                    لا توجد طلبات لعرضها
                </p>
                <p class="mt-1 text-sm" style="color: var(--text-muted)">
                    ستظهر هنا طلبات استبدال البطاقات الجامعية عند تقديمها.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-right text-sm">
                    <thead>
                        <tr style="background: var(--surface); color: var(--text-muted)">
                            <th class="px-4 py-3 font-semibold">الطالب</th>
                            <th class="px-4 py-3 font-semibold">الرقم الجامعي</th>
                            <th class="px-4 py-3 font-semibold">نوع الطلب</th>
                            <th class="px-4 py-3 font-semibold">الفصل الدراسي</th>
                            <th class="px-4 py-3 font-semibold">تاريخ الطلب</th>
                            <th class="px-4 py-3 font-semibold">الحالة</th>
                            <th class="px-4 py-3 font-semibold">التفاصيل</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($replacementRequests as $replacementRequest)
                            @php
                                $student = $replacementRequest->student;

                                $statusLabels = [
                                    'pending' => 'قيد المراجعة',
                                    'approved' => 'معتمد',
                                    'rejected' => 'مرفوض',
                                ];

                                $statusColors = [
                                    'pending' => '#d97706',
                                    'approved' => '#16a34a',
                                    'rejected' => '#dc2626',
                                ];

                                $reasonLabels = [
                                    'lost' => 'بدل فاقد',
                                    'damaged' => 'بدل تالف',
                                ];
                            @endphp

                            <tr class="border-t"
                                style="border-color: var(--border); color: var(--text)">
                                <td class="px-4 py-4 font-semibold">
                                    {{ $student?->display_name ?? '—' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $student?->student_number ?? '—' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $reasonLabels[$replacementRequest->reason] ?? $replacementRequest->reason }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $replacementRequest->studentIdCard?->semester?->name
                                        ?? $replacementRequest->studentIdCard?->semester?->code
                                        ?? '—' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $replacementRequest->created_at?->format('Y-m-d') ?? '—' }}
                                </td>

                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                          style="background: color-mix(in srgb, {{ $statusColors[$replacementRequest->status] ?? '#64748b' }} 12%, transparent); color: {{ $statusColors[$replacementRequest->status] ?? '#64748b' }}">
                                        {{ $statusLabels[$replacementRequest->status] ?? $replacementRequest->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-4">
                                    <a href="{{ route('registrar.id-card-replacements.show', $replacementRequest) }}"
                                       class="inline-flex items-center rounded-lg border px-3 py-2 text-xs font-semibold"
                                       style="border-color: var(--border); color: var(--text)">
                                        عرض التفاصيل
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
