
@extends('layouts.app')

@section('title', 'إحصاءات عامة')

@section('content')
<div class="general-statistics-page container mx-auto p-4 sm:p-6" dir="rtl">

    <style>
        .general-statistics-page {
            color: var(--text);
        }

        .general-statistics-page .page-back {
            color: var(--text-muted);
            transition: color .2s ease;
        }

        .general-statistics-page .page-back:hover {
            color: #0d9488;
        }

        .general-statistics-page .page-description {
            color: var(--text-muted);
        }

        .general-statistics-page .statistics-section {
            margin-bottom: 2rem;
        }

        .general-statistics-page .section-heading {
            color: var(--text);
            font-size: 1rem;
            font-weight: 700;
            padding-bottom: .75rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .general-statistics-page .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            padding: 1.1rem;
            min-width: 0;
            transition: border-color .15s ease;
        }

        .general-statistics-page .stat-card:hover {
            border-color: #0d9488;
        }

        .general-statistics-page .stat-label {
            color: var(--text-muted);
            font-size: .8125rem;
            font-weight: 500;
            margin-bottom: .65rem;
            line-height: 1.6;
        }

        .general-statistics-page .stat-value {
            color: var(--text);
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.3;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .general-statistics-page .stat-card.money-card .stat-value {
            color: #0d9488;
        }

        .general-statistics-page .export-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            padding: .55rem 1rem;
            border-radius: .4rem;
            color: #fff;
            font-size: .8125rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color .2s ease;
        }

        .general-statistics-page .export-excel {
            background: #15803d;
        }

        .general-statistics-page .export-excel:hover {
            background: #166534;
        }

        .general-statistics-page .export-pdf {
            background: #b91c1c;
        }

        .general-statistics-page .export-pdf:hover {
            background: #991b1b;
        }

        @media (max-width: 640px) {
            .general-statistics-page {
                padding-left: .75rem;
                padding-right: .75rem;
            }

            .general-statistics-page .stat-value {
                font-size: 1.4rem;
            }

            .general-statistics-page .export-button {
                flex: 1;
                padding: .55rem .65rem;
            }
        }
    </style>

    @php
        $labels = [
            'students_total' => ['الطلاب (إجمالي)', 'students_total'],
            'students_active' => ['الطلاب (نشط)', 'students_active'],
            'programs_total' => ['البرامج (إجمالي)', 'programs_total'],
            'programs_active' => ['البرامج (نشط)', 'programs_active'],
            'courses_total' => ['المقررات (إجمالي)', 'courses_total'],
            'courses_active' => ['المقررات (نشط)', 'courses_active'],
            'semesters_total' => ['الفصول (إجمالي)', 'semesters_total'],
            'semesters_active' => ['الفصول (نشط)', 'semesters_active'],
            'registrations_total' => ['التسجيلات', 'registrations_total'],
            'results_total' => ['النتائج (إجمالي)', 'results_total'],
            'results_published' => ['النتائج (منشور)', 'results_published'],
            'invoices_total' => ['الفواتير (إجمالي)', 'invoices_total'],
            'invoices_unpaid' => ['الفواتير (غير مدفوعة)', 'invoices_unpaid'],
            'payments_total' => ['المدفوعات (عدد)', 'payments_total'],
            'payments_sum' => ['إجمالي المدفوعات (مبلغ)', 'cents'],
            'invoices_billed_sum' => ['إجمالي الفواتير (مبلغ)', 'cents'],
            'invoices_paid_sum' => ['إجمالي المسدّد (مبلغ)', 'cents'],
        ];

        $groups = [
            'الطلاب والبرامج الأكاديمية' => [
                'students_total',
                'students_active',
                'programs_total',
                'programs_active',
            ],
            'المقررات والفصول والتسجيلات' => [
                'courses_total',
                'courses_active',
                'semesters_total',
                'semesters_active',
                'registrations_total',
            ],
            'النتائج الأكاديمية' => [
                'results_total',
                'results_published',
            ],
            'الفواتير والمدفوعات' => [
                'invoices_total',
                'invoices_unpaid',
                'payments_total',
                'payments_sum',
                'invoices_billed_sum',
                'invoices_paid_sum',
            ],
        ];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
        <div>
            <a href="{{ route('reports.index') }}"
               class="page-back inline-flex items-center gap-2 text-sm font-medium mb-4">
                <span aria-hidden="true">←</span>
                <span>التقارير</span>
            </a>

            <h1 class="text-xl sm:text-2xl font-bold">
                إحصاءات عامة
            </h1>

            <p class="page-description text-sm mt-2">
                نظرة عامة على المؤشرات الأكاديمية والمالية للنظام.
            </p>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('reports.general-statistics.excel') }}"
               class="export-button export-excel">
                تصدير Excel
            </a>

            <a href="{{ route('reports.general-statistics.pdf') }}"
               class="export-button export-pdf">
                تصدير PDF
            </a>
        </div>
    </div>

    @foreach($groups as $groupTitle => $keys)
        @php
            $groupStats = collect($stats)->only($keys);
        @endphp

        @if($groupStats->isNotEmpty())
            <section class="statistics-section">
                <h2 class="section-heading">
                    {{ $groupTitle }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                    @foreach($groupStats as $key => $val)
                        @if(isset($labels[$key]))
                            @php
                                [$label, $type] = $labels[$key];

                                $display = $type === 'cents'
                                    ? number_format($val / 100, 2)
                                    : number_format((float) $val);
                            @endphp

                            <div class="stat-card {{ $type === 'cents' ? 'money-card' : '' }}">
                                <div class="stat-label">
                                    {{ $label }}
                                </div>

                                <div class="stat-value">
                                    {{ $display }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

</div>
@endsection
