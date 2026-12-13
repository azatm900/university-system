
@extends('layouts.app')

@section('title', 'تسجيلات فصل')

@section('content')
<div class="semester-registrations-page container mx-auto p-4 sm:p-6" dir="rtl">

    <style>
        .semester-registrations-page {
            color: var(--text);
        }

        .semester-registrations-page .page-back {
            color: var(--text-muted);
            transition: color .2s ease;
        }

        .semester-registrations-page .page-back:hover {
            color: #0d9488;
        }

        .semester-registrations-page .page-description {
            color: var(--text-muted);
        }

        .semester-registrations-page .table-wrapper {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            overflow: hidden;
        }

        .semester-registrations-page .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .semester-registrations-page table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
        }

        .semester-registrations-page thead {
            background: var(--surface-2);
        }

        .semester-registrations-page th {
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
            padding: .9rem 1rem;
            text-align: right;
            border-bottom: 1px solid var(--border);
        }

        .semester-registrations-page td {
            color: var(--text);
            font-size: .875rem;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .semester-registrations-page tbody tr:last-child td {
            border-bottom: none;
        }

        .semester-registrations-page tbody tr {
            transition: background-color .15s ease;
        }

        .semester-registrations-page tbody tr:hover {
            background: var(--surface-2);
        }

        .semester-registrations-page .semester-code {
            font-family: monospace;
            font-weight: 600;
            white-space: nowrap;
        }

        .semester-registrations-page .semester-date {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .semester-registrations-page .status-active {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: #15803d;
            font-size: .8125rem;
            font-weight: 600;
        }

        .semester-registrations-page .status-active::before {
            content: "";
            width: .4rem;
            height: .4rem;
            border-radius: 50%;
            background: #16a34a;
        }

        .semester-registrations-page .status-inactive {
            color: var(--text-muted);
        }

        .semester-registrations-page .view-button {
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

        .semester-registrations-page .view-button:hover {
            background: #0f766e;
        }

        .semester-registrations-page .empty-state {
            color: var(--text-muted);
            text-align: center;
            padding: 2.5rem 1rem;
        }

        @media (max-width: 640px) {
            .semester-registrations-page {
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
            تسجيلات فصل
        </h1>

        <p class="page-description text-sm">
            اختر فصلاً لعرض تسجيلاته.
        </p>
    </div>

    <div class="table-wrapper">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>الكود</th>
                        <th>الاسم</th>
                        <th>البداية</th>
                        <th>النهاية</th>
                        <th>الحالة</th>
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

                            <td class="semester-date">
                                {{ $s->start_date }}
                            </td>

                            <td class="semester-date">
                                {{ $s->end_date }}
                            </td>

                            <td>
                                @if($s->is_active)
                                    <span class="status-active">نشط</span>
                                @else
                                    <span class="status-inactive">—</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('reports.semester-registrations.show', $s) }}"
                                   class="view-button">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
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
