
@extends('layouts.app')

@section('title', 'إيرادات فصل')

@section('content')
<div class="semester-revenue-page container mx-auto p-4 sm:p-6" dir="rtl">

    <style>
        .semester-revenue-page {
            color: var(--text);
        }

        .semester-revenue-page .page-back {
            color: var(--text-muted);
            transition: color .2s ease;
        }

        .semester-revenue-page .page-back:hover {
            color: #0d9488;
        }

        .semester-revenue-page .page-description {
            color: var(--text-muted);
        }

        .semester-revenue-page .table-wrapper {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            overflow: hidden;
        }

        .semester-revenue-page .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .semester-revenue-page table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        .semester-revenue-page thead {
            background: var(--surface-2);
        }

        .semester-revenue-page th {
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
            padding: .9rem 1rem;
            text-align: right;
            border-bottom: 1px solid var(--border);
        }

        .semester-revenue-page td {
            color: var(--text);
            font-size: .875rem;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .semester-revenue-page tbody tr:last-child td {
            border-bottom: none;
        }

        .semester-revenue-page tbody tr {
            transition: background-color .15s ease;
        }

        .semester-revenue-page tbody tr:hover {
            background: var(--surface-2);
        }

        .semester-revenue-page .semester-code {
            font-family: monospace;
            font-weight: 600;
            white-space: nowrap;
        }

        .semester-revenue-page .semester-period {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            color: var(--text-muted);
        }

        .semester-revenue-page .view-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0d9488;
            color: #fff;
            padding: .4rem 1rem;
            border-radius: .375rem;
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color .2s ease;
        }

        .semester-revenue-page .view-button:hover {
            background: #0f766e;
        }

        .semester-revenue-page .empty-state {
            color: var(--text-muted);
            text-align: center;
            padding: 2.5rem 1rem;
        }

        @media (max-width: 640px) {
            .semester-revenue-page {
                padding-left: .75rem;
                padding-right: .75rem;
            }
        }
    </style>

    <div class="mb-5">
        <a href="{{ route('reports.index') }}"
           class="page-back inline-flex items-center gap-2 text-sm font-medium">
            <span aria-hidden="true">←</span>
            <span>التقارير</span>
        </a>
    </div>

    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold mb-2">
            إيرادات فصل
        </h1>

        <p class="page-description text-sm">
            اختر فصلاً لعرض إيراداته.
        </p>
    </div>

    <div class="table-wrapper">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>الكود</th>
                        <th>الاسم</th>
                        <th>الفترة</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($semesters as $s)
                        <tr>
                            <td class="semester-code">
                                {{ $s->code }}
                            </td>

                            <td class="font-medium">
                                {{ $s->name }}
                            </td>

                            <td class="semester-period">
                                {{ $s->start_date }} → {{ $s->end_date }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('reports.semester-revenue.show', $s) }}"
                                   class="view-button">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                لا توجد فصول.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
