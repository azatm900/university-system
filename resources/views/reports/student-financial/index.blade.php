
@extends('layouts.app')

@section('title', 'كشف مالي طالب')

@section('content')
<div class="student-financial-page container mx-auto p-4 sm:p-6" dir="rtl">

    <style>
        .student-financial-page {
            color: var(--text);
        }

        .student-financial-page .page-back {
            color: var(--text-muted);
            transition: color .2s ease;
        }

        .student-financial-page .page-back:hover {
            color: #0d9488;
        }

        .student-financial-page .page-description {
            color: var(--text-muted);
        }

        .student-financial-page .table-wrapper {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            overflow: hidden;
        }

        .student-financial-page .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .student-financial-page table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        .student-financial-page thead {
            background: var(--surface-2);
        }

        .student-financial-page th {
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
            padding: .9rem 1rem;
            text-align: right;
            border-bottom: 1px solid var(--border);
        }

        .student-financial-page td {
            color: var(--text);
            font-size: .875rem;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .student-financial-page tbody tr:last-child td {
            border-bottom: none;
        }

        .student-financial-page tbody tr {
            transition: background-color .15s ease;
        }

        .student-financial-page tbody tr:hover {
            background: var(--surface-2);
        }

        .student-financial-page .student-number {
            font-family: monospace;
            font-weight: 600;
            white-space: nowrap;
        }

        .student-financial-page .view-button {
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

        .student-financial-page .view-button:hover {
            background: #0f766e;
        }

        .student-financial-page .empty-state {
            color: var(--text-muted);
            text-align: center;
            padding: 2.5rem 1rem;
        }

        @media (max-width: 640px) {
            .student-financial-page {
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
            كشف مالي طالب
        </h1>

        <p class="page-description text-sm">
            اختر طالباً لعرض كشفه المالي.
        </p>
    </div>

    <div class="table-wrapper">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>الرقم الجامعي</th>
                        <th>الاسم</th>
                        <th>البرنامج</th>
                        <th class="text-center">الإجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $s)
                        <tr>
                            <td class="student-number">
                                {{ $s->student_number }}
                            </td>

                            <td class="font-medium">
                                {{ $s->user?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $s->program?->name ?? '—' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('reports.student-financial.show', $s) }}"
                                   class="view-button">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                لا يوجد طلاب.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
