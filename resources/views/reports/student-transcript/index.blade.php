
@extends('layouts.app')

@section('title', 'كشف درجات طالب')

@section('content')
<div class="student-transcript-page container mx-auto p-4 sm:p-6" dir="rtl">

    <style>
        .student-transcript-page {
            color: var(--text);
        }

        .student-transcript-page .page-back {
            color: var(--text-muted);
            transition: color .2s ease;
        }

        .student-transcript-page .page-back:hover {
            color: #0d9488;
        }

        .student-transcript-page .page-description {
            color: var(--text-muted);
        }

        .student-transcript-page .transcript-table-wrapper {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            overflow: hidden;
        }

        .student-transcript-page .transcript-table-scroll {
            overflow-x: auto;
            width: 100%;
        }

        .student-transcript-page table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        .student-transcript-page thead {
            background: var(--surface-2);
        }

        .student-transcript-page th {
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
            padding: .9rem 1rem;
            text-align: right;
            border-bottom: 1px solid var(--border);
        }

        .student-transcript-page td {
            color: var(--text);
            font-size: .875rem;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .student-transcript-page tbody tr:last-child td {
            border-bottom: none;
        }

        .student-transcript-page tbody tr {
            transition: background-color .15s ease;
        }

        .student-transcript-page tbody tr:hover {
            background: var(--surface-2);
        }

        .student-transcript-page .student-number {
            font-family: monospace;
            font-weight: 600;
            white-space: nowrap;
        }

        .student-transcript-page .view-button {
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

        .student-transcript-page .view-button:hover {
            background: #0f766e;
        }

        .student-transcript-page .empty-state {
            color: var(--text-muted);
            text-align: center;
            padding: 2.5rem 1rem;
        }

        @media (max-width: 640px) {
            .student-transcript-page {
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
            كشف درجات طالب
        </h1>

        <p class="page-description text-sm">
            اختر طالباً من القائمة لعرض كشف درجاته.
        </p>
    </div>

    <div class="transcript-table-wrapper">
        <div class="transcript-table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>الرقم الجامعي</th>
                        <th>الاسم</th>
                        <th>البرنامج</th>
                        <th>الحالة</th>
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

                            <td>
                                @include('partials.enum-label', ['value' => $s->status])
                            </td>

                            <td class="text-center">
                                <a href="{{ route('reports.student-transcript.show', $s) }}"
                                   class="view-button">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                لا يوجد طلاب مسجّلون.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
