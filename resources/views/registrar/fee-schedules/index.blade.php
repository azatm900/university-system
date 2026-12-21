@extends('layouts.app')

@section('title', 'لوائح الرسوم الدراسية')

@section('content')

<style>
    .fee-schedules-page {
        --fee-primary: var(--color-brand-800, #0f766e);
        --fee-primary-dark: var(--color-brand-900, #134e4a);
        --fee-border: var(--border);
        --fee-muted: var(--text-muted);
        --fee-text: var(--text);
        --fee-surface: var(--surface);
        --fee-surface-2: var(--surface-2);
        color: var(--fee-text);
        padding-bottom: 2rem;
    }

    .fee-schedules-page .page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 1.75rem;
    }

    .fee-schedules-page .heading-content {
        min-width: 0;
    }

    .fee-schedules-page .page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-bottom: .45rem;
        color: var(--fee-primary);
        font-size: .78rem;
        font-weight: 700;
    }

    .fee-schedules-page .page-title {
        margin: 0 0 .4rem;
        color: var(--fee-text);
        font-size: clamp(1.4rem, 2vw, 1.8rem);
        font-weight: 750;
        line-height: 1.5;
        letter-spacing: -.025em;
    }

    .fee-schedules-page .page-description {
        margin: 0;
        color: var(--fee-muted);
        font-size: .9rem;
        line-height: 1.8;
    }

    .fee-schedules-page .btn {
        min-height: 40px;
        padding: .55rem .95rem;
        border-radius: .5rem;
        font-size: .86rem;
        font-weight: 650;
        transition: background-color 150ms ease,
                    border-color 150ms ease,
                    color 150ms ease,
                    transform 150ms ease;
    }

    .fee-schedules-page .btn-primary {
        color: #fff;
        background: var(--fee-primary);
        border-color: var(--fee-primary);
        box-shadow: none;
    }

    .fee-schedules-page .btn-primary:hover {
        color: #fff;
        background: var(--fee-primary-dark);
        border-color: var(--fee-primary-dark);
        transform: translateY(-1px);
    }

    .fee-schedules-page .btn-outline-primary {
        color: var(--fee-primary);
        background: var(--fee-surface);
        border-color: var(--fee-border);
    }

    .fee-schedules-page .btn-outline-primary:hover {
        color: var(--fee-primary-dark);
        background: var(--fee-surface-2);
        border-color: var(--fee-primary);
    }

    .fee-schedules-page .btn-outline-secondary {
        color: var(--fee-muted);
        background: var(--fee-surface);
        border-color: var(--fee-border);
    }

    .fee-schedules-page .btn-outline-secondary:hover {
        color: var(--fee-text);
        background: var(--fee-surface-2);
        border-color: var(--fee-muted);
    }

    .fee-schedules-page .btn:focus-visible,
    .fee-schedules-page .form-select:focus-visible {
        outline: 3px solid rgba(13, 148, 136, .2);
        outline-offset: 2px;
        box-shadow: none;
    }

    .fee-schedules-page .alert {
        margin-bottom: 1rem;
        border-radius: .55rem;
        font-size: .88rem;
    }

    .fee-schedules-page .section-card {
        overflow: hidden;
        background: var(--fee-surface);
        border: 1px solid var(--fee-border);
        border-radius: .7rem;
        box-shadow: none;
    }

    .fee-schedules-page .filter-card {
        margin-bottom: 1.35rem;
    }

    .fee-schedules-page .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.2rem;
        border-bottom: 1px solid var(--fee-border);
    }

    .fee-schedules-page .section-heading {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin: 0;
        color: var(--fee-text);
        font-size: .94rem;
        font-weight: 750;
    }

    .fee-schedules-page .heading-icon {
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border-radius: .45rem;
        background: var(--fee-surface-2);
        color: var(--fee-primary);
        font-size: .9rem;
    }

    .fee-schedules-page .filter-body {
        padding: 1.1rem 1.2rem 1.2rem;
    }

    .fee-schedules-page .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
        gap: 1rem;
        align-items: end;
    }

    .fee-schedules-page .filter-field {
        min-width: 0;
    }

    .fee-schedules-page .form-label {
        display: block;
        margin-bottom: .45rem;
        color: var(--fee-text);
        font-size: .82rem;
        font-weight: 650;
    }

    .fee-schedules-page .form-select {
        width: 100%;
        min-height: 43px;
        padding: .5rem .75rem;
        border: 1px solid var(--fee-border);
        border-radius: .5rem;
        background-color: var(--fee-surface);
        color: var(--fee-text);
        font-size: .86rem;
    }

    .fee-schedules-page .form-select:focus {
        border-color: var(--fee-primary);
        box-shadow: 0 0 0 .15rem rgba(13, 148, 136, .1);
    }

    .fee-schedules-page .filter-actions {
        display: flex;
        align-items: center;
        gap: .5rem;
        white-space: nowrap;
    }

    .fee-schedules-page .table-header-content {
        min-width: 0;
    }

    .fee-schedules-page .table-meta {
        color: var(--fee-muted);
        font-size: .8rem;
        white-space: nowrap;
    }

    .fee-schedules-page .result-count {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .65rem;
        border: 1px solid var(--fee-border);
        border-radius: .4rem;
        background: var(--fee-surface-2);
        color: var(--fee-text);
        font-size: .8rem;
        font-weight: 650;
    }

    .fee-schedules-page .table-responsive {
        scrollbar-width: thin;
    }

    .fee-schedules-page .fee-table {
        width: 100%;
        min-width: 950px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .fee-schedules-page .fee-table thead th {
        padding: .9rem .8rem;
        background: var(--fee-surface-2);
        color: var(--fee-muted);
        border-bottom: 1px solid var(--fee-border);
        font-size: .76rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .fee-schedules-page .fee-table tbody td {
        padding: .95rem .8rem;
        color: var(--fee-text);
        border-bottom: 1px solid var(--fee-border);
        font-size: .84rem;
        vertical-align: middle;
    }

    .fee-schedules-page .fee-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .fee-schedules-page .fee-table tbody tr {
        transition: background-color 130ms ease;
    }

    .fee-schedules-page .fee-table tbody tr:hover {
        background: var(--fee-surface-2);
    }

    .fee-schedules-page .schedule-title {
        max-width: 250px;
        color: var(--fee-text);
        font-weight: 750;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .fee-schedules-page .schedule-meta {
        display: flex;
        align-items: center;
        gap: .35rem;
        margin-top: .3rem;
        color: var(--fee-muted);
        font-size: .75rem;
    }

    .fee-schedules-page .schedule-meta i {
        font-size: .75rem;
    }

    .fee-schedules-page .batch-name {
        color: var(--fee-text);
        font-weight: 650;
    }

    .fee-schedules-page .cell-subtitle {
        display: block;
        margin-top: .2rem;
        color: var(--fee-muted);
        font-size: .75rem;
    }

    .fee-schedules-page .version-badge,
    .fee-schedules-page .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        padding: .35rem .6rem;
        border-radius: .4rem;
        font-size: .75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .fee-schedules-page .version-badge {
        background: var(--fee-surface-2);
        color: var(--fee-muted);
        border: 1px solid var(--fee-border);
    }

    .fee-schedules-page .status-approved {
        background: rgba(16, 185, 129, .12);
        color: #059669;
    }

    .fee-schedules-page .status-draft {
        background: rgba(245, 158, 11, .12);
        color: #d97706;
    }

    .fee-schedules-page .status-superseded {
        background: var(--fee-surface-2);
        color: var(--fee-muted);
    }

    .fee-schedules-page .item-count {
        display: inline-flex;
        min-width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        padding: 0 .45rem;
        border-radius: .4rem;
        background: var(--fee-surface-2);
        color: var(--fee-text);
        font-size: .82rem;
        font-weight: 700;
    }

    .fee-schedules-page .date-value {
        color: var(--fee-text);
        font-size: .82rem;
        white-space: nowrap;
    }

    .fee-schedules-page .action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
    }

    .fee-schedules-page .action-button {
        display: inline-flex;
        width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: .45rem;
    }

    .fee-schedules-page .action-button i {
        font-size: .9rem;
    }

    .fee-schedules-page .empty-state {
        padding: 3.5rem 1rem;
        text-align: center;
    }

    .fee-schedules-page .empty-state-icon {
        display: inline-flex;
        width: 54px;
        height: 54px;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        border: 1px solid var(--fee-border);
        border-radius: .7rem;
        background: var(--fee-surface-2);
        color: var(--fee-muted);
        font-size: 1.4rem;
    }

    .fee-schedules-page .empty-state h6 {
        margin-bottom: .5rem;
        color: var(--fee-text);
        font-size: .95rem;
        font-weight: 750;
    }

    .fee-schedules-page .empty-state p {
        max-width: 420px;
        margin: 0 auto 1.1rem;
        color: var(--fee-muted);
        font-size: .84rem;
        line-height: 1.8;
    }

    .fee-schedules-page .table-footer {
        display: flex;
        justify-content: flex-start;
        padding: .9rem 1.2rem;
        border-top: 1px solid var(--fee-border);
        background: var(--fee-surface);
    }

    .fee-schedules-page .pagination {
        gap: .2rem;
        margin: 0;
    }

    .fee-schedules-page .pagination .page-link {
        margin-inline: 1px;
        border-color: var(--fee-border);
        border-radius: .4rem;
        background: var(--fee-surface);
        color: var(--fee-primary);
        font-size: .82rem;
    }

    .fee-schedules-page .pagination .page-item.active .page-link {
        background: var(--fee-primary);
        border-color: var(--fee-primary);
        color: #fff;
    }

    .fee-schedules-page .pagination .page-link:focus {
        box-shadow: 0 0 0 .15rem rgba(13, 148, 136, .12);
    }

    @media (max-width: 1100px) {
        .fee-schedules-page .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fee-schedules-page .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 767.98px) {
        .fee-schedules-page {
            padding-inline: .85rem;
        }

        .fee-schedules-page .page-heading {
            align-items: stretch;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.35rem;
        }

        .fee-schedules-page .page-heading > a {
            width: 100%;
        }

        .fee-schedules-page .section-header {
            padding-inline: 1rem;
        }

        .fee-schedules-page .filter-body {
            padding: 1rem;
        }

        .fee-schedules-page .table-footer {
            overflow-x: auto;
        }

        .fee-schedules-page .pagination {
            flex-wrap: nowrap;
        }
    }

    @media (max-width: 575.98px) {
        .fee-schedules-page .filter-grid {
            grid-template-columns: 1fr;
            gap: .85rem;
        }

        .fee-schedules-page .filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-column: auto;
            padding-top: .2rem;
        }

        .fee-schedules-page .filter-actions .btn {
            justify-content: center;
            padding-inline: .4rem;
        }

        .fee-schedules-page .section-heading {
            font-size: .88rem;
        }

        .fee-schedules-page .table-meta {
            font-size: .76rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fee-schedules-page *,
        .fee-schedules-page *::before,
        .fee-schedules-page *::after {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>

<div class="container-fluid py-4 fee-schedules-page" dir="rtl">

    {{-- رأس الصفحة --}}
    <div class="page-heading">
        <div class="heading-content">
            <div class="page-eyebrow">
                <i class="bi bi-receipt"></i>
                الإدارة المالية
            </div>

            <h2 class="page-title">لوائح الرسوم الدراسية</h2>

            <p class="page-description">
                إدارة اللوائح المعتمدة والمسودات وإصدارات الرسوم الخاصة بالدفعات الدراسية.
            </p>
        </div>

        <a href="{{ route('registrar.fee-schedules.create') }}"
           class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-plus-lg"></i>
            إنشاء لائحة رسوم
        </a>
    </div>

    {{-- رسائل النظام --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="إغلاق"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="إغلاق"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-2">يرجى مراجعة البيانات التالية:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- البحث والتصفية --}}
    <section class="section-card filter-card">
        <div class="section-header">
            <h6 class="section-heading">
                <span class="heading-icon">
                    <i class="bi bi-funnel"></i>
                </span>
                البحث والتصفية
            </h6>
        </div>

        <div class="filter-body">
            <form method="GET" action="{{ route('registrar.fee-schedules.index') }}">
                <div class="filter-grid">

                    <div class="filter-field">
                        <label class="form-label">البرنامج الأكاديمي</label>
                        <select name="program_id" class="form-select">
                            <option value="">كل البرامج</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}"
                                    @selected(request('program_id') == $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label class="form-label">الدفعة الدراسية</label>
                        <select name="batch_id" class="form-select">
                            <option value="">كل الدفعات</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}"
                                    @selected(request('batch_id') == $batch->id)>
                                    {{ $batch->name }} — {{ $batch->program?->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label class="form-label">حالة اللائحة</label>
                        <select name="status" class="form-select">
                            <option value="">كل الحالات</option>
                            <option value="draft" @selected(request('status') === 'draft')>
                                مسودة
                            </option>
                            <option value="approved" @selected(request('status') === 'approved')>
                                معتمدة
                            </option>
                            <option value="superseded" @selected(request('status') === 'superseded')>
                                إصدار سابق
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            تطبيق
                        </button>

                        <a href="{{ route('registrar.fee-schedules.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            إعادة ضبط
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </section>

    {{-- جدول اللوائح --}}
    <section class="section-card table-card">
        <div class="section-header">
            <div class="table-header-content">
                <h6 class="section-heading">
                    <span class="heading-icon">
                        <i class="bi bi-journal-text"></i>
                    </span>
                    سجل لوائح الرسوم
                </h6>
            </div>

            <span class="result-count">
                <i class="bi bi-list-ul"></i>
                عدد النتائج: {{ $schedules->total() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle fee-table">
                <thead>
                    <tr>
                        <th class="px-3">اللائحة</th>
                        <th>البرنامج</th>
                        <th>الدفعة</th>
                        <th>الإصدار</th>
                        <th>عدد البنود</th>
                        <th>تاريخ السريان</th>
                        <th>الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td class="px-3">
                                <div class="schedule-title">
                                    {{ $schedule->title }}
                                </div>

                                <div class="schedule-meta">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $schedule->created_at?->format('Y-m-d') }}
                                </div>
                            </td>

                            <td>
                                {{ $schedule->batch?->program?->name ?? '—' }}
                            </td>

                            <td>
                                <div class="batch-name">
                                    {{ $schedule->batch?->name ?? '—' }}
                                </div>

                                @if($schedule->batch?->code)
                                    <span class="cell-subtitle">
                                        {{ $schedule->batch->code }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="version-badge">
                                    <i class="bi bi-layers"></i>
                                    الإصدار {{ $schedule->version }}
                                </span>
                            </td>

                            <td>
                                <span class="item-count">
                                    {{ $schedule->items_count ?? 0 }}
                                </span>
                            </td>

                            <td>
                                <span class="date-value">
                                    {{ $schedule->effective_from?->format('Y-m-d') ?? 'غير محدد' }}
                                </span>
                            </td>

                            <td>
                                @if($schedule->status === 'approved')
                                    <span class="status-badge status-approved">
                                        <i class="bi bi-check-circle"></i>
                                        معتمدة
                                    </span>
                                @elseif($schedule->status === 'draft')
                                    <span class="status-badge status-draft">
                                        <i class="bi bi-pencil"></i>
                                        مسودة
                                    </span>
                                @else
                                    <span class="status-badge status-superseded">
                                        <i class="bi bi-clock-history"></i>
                                        إصدار سابق
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="action-group">
                                    <a href="{{ route('registrar.fee-schedules.show', $schedule) }}"
                                       class="btn btn-sm btn-outline-primary action-button"
                                       title="عرض التفاصيل"
                                       aria-label="عرض التفاصيل">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if($schedule->status === 'draft')
                                        <a href="{{ route('registrar.fee-schedules.edit', $schedule) }}"
                                           class="btn btn-sm btn-outline-secondary action-button"
                                           title="تعديل المسودة"
                                           aria-label="تعديل المسودة">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-journal-x"></i>
                                    </div>

                                    <h6>لا توجد لوائح رسوم</h6>

                                    <p>
                                        لم يتم العثور على لوائح تطابق خيارات البحث المحددة.
                                    </p>

                                    <a href="{{ route('registrar.fee-schedules.create') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i>
                                        إنشاء أول لائحة رسوم
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($schedules->hasPages())
            <div class="table-footer">
                {{ $schedules->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
