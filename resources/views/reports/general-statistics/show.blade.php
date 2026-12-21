@extends('layouts.app')

@section('title', __('reports.general_statistics_page.title'))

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
            'students_total' => 'students_total',
            'students_active' => 'students_active',
            'programs_total' => 'programs_total',
            'programs_active' => 'programs_active',
            'courses_total' => 'courses_total',
            'courses_active' => 'courses_active',
            'semesters_total' => 'semesters_total',
            'semesters_active' => 'semesters_active',
            'registrations_total' => 'registrations_total',
            'results_total' => 'results_total',
            'results_published' => 'results_published',
            'invoices_total' => 'invoices_total',
            'invoices_unpaid' => 'invoices_unpaid',
            'payments_total' => 'payments_total',
            'payments_sum' => 'payments_sum',
            'invoices_billed_sum' => 'invoices_billed_sum',
            'invoices_paid_sum' => 'invoices_paid_sum',
        ];

        $moneyKeys = [
            'payments_sum',
            'invoices_billed_sum',
            'invoices_paid_sum',
        ];

        $groups = [
            __('reports.general_statistics_page.groups.students_programs') => [
                'students_total',
                'students_active',
                'programs_total',
                'programs_active',
            ],
            __('reports.general_statistics_page.groups.courses_semesters') => [
                'courses_total',
                'courses_active',
                'semesters_total',
                'semesters_active',
                'registrations_total',
            ],
            __('reports.general_statistics_page.groups.academic_results') => [
                'results_total',
                'results_published',
            ],
            __('reports.general_statistics_page.groups.invoices_payments') => [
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
                <span>{{ __('reports.general_statistics_page.back') }}</span>
            </a>

            <h1 class="text-xl sm:text-2xl font-bold">
                {{ __('reports.general_statistics_page.title') }}
            </h1>

            <p class="page-description text-sm mt-2">
                {{ __('reports.general_statistics_page.subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('reports.general-statistics.excel') }}"
               class="export-button export-excel">
                {{ __('reports.general_statistics_page.export_excel') }}
            </a>

            <a href="{{ route('reports.general-statistics.pdf') }}"
               class="export-button export-pdf">
                {{ __('reports.general_statistics_page.export_pdf') }}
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
                                $type = in_array($key, $moneyKeys, true) ? 'cents' : 'number';

                                $display = $type === 'cents'
                                    ? number_format($val / 100, 2)
                                    : number_format((float) $val);
                            @endphp

                            <div class="stat-card {{ $type === 'cents' ? 'money-card' : '' }}">
                                <div class="stat-label">
                                    {{ __('reports.general_statistics_page.statistics.' . $labels[$key]) }}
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
