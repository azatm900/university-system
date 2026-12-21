@extends('layouts.app')

@section('title', 'تفاصيل لائحة الرسوم')

@section('content')
<style>
    .fee-show {
        --fee-brand: #0d9488;
        --fee-brand-dark: #115e59;
        --fee-soft: rgba(13,148,136,.09);
        color: var(--text);
    }

    .fee-show .fee-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
    }

    .fee-show .fee-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid var(--border);
    }

    .fee-show .fee-card-body {
        padding: 20px;
    }

    .fee-show .fee-heading-icon {
        display: flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--fee-soft);
        color: var(--fee-brand);
        font-size: 18px;
    }

    .fee-show .fee-button {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 700;
        transition: background .18s ease, border-color .18s ease;
    }

    .fee-show .fee-button-primary {
        background: var(--fee-brand-dark);
        border: 1px solid var(--fee-brand-dark);
        color: white;
    }

    .fee-show .fee-button-primary:hover {
        background: #134e4a;
        color: white;
    }

    .fee-show .fee-button-secondary {
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--text);
    }

    .fee-show .fee-button-secondary:hover {
        background: var(--surface-2);
    }

    .fee-show .fee-button-danger {
        background: transparent;
        border: 1px solid #dc2626;
        color: #dc2626;
    }

    .fee-show .fee-button-danger:hover {
        background: rgba(220,38,38,.08);
    }

    .fee-show .fee-button:focus-visible,
    .fee-show button:focus-visible,
    .fee-show a:focus-visible {
        outline: 2px solid var(--fee-brand);
        outline-offset: 3px;
    }

    .fee-show .fee-status-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 18px 20px;
        border: 1px solid var(--border);
        border-right: 4px solid var(--fee-brand);
        border-radius: 12px;
        background: var(--surface);
    }

    .fee-show .fee-status-panel.status-draft {
        border-right-color: #d97706;
    }

    .fee-show .fee-status-panel.status-approved {
        border-right-color: #16a34a;
    }

    .fee-show .fee-status-panel.status-superseded {
        border-right-color: #64748b;
    }

    .fee-show .fee-status-description {
        margin-top: 5px;
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .fee-show .fee-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fee-show .status-badge-draft {
        color: #b45309;
        background: rgba(245,158,11,.12);
        border: 1px solid rgba(245,158,11,.3);
    }

    .fee-show .status-badge-approved {
        color: #15803d;
        background: rgba(34,197,94,.10);
        border: 1px solid rgba(34,197,94,.25);
    }

    .fee-show .status-badge-superseded {
        color: var(--text-muted);
        background: var(--surface-2);
        border: 1px solid var(--border);
    }

    .fee-show .fee-summary-grid {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 13px;
    }

    .fee-show .fee-summary-item {
        min-width: 0;
        padding: 17px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
    }

    .fee-show .fee-summary-label {
        display: block;
        margin-bottom: 9px;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .fee-show .fee-summary-value {
        color: var(--text);
        font-size: 14px;
        font-weight: 750;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .fee-show .fee-summary-amount {
        font-size: 21px;
        font-variant-numeric: tabular-nums;
    }

    .fee-show .fee-summary-note {
        display: block;
        margin-top: 6px;
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .fee-show .fee-detail-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 22px 30px;
    }

    .fee-show .fee-detail-item {
        min-width: 0;
    }

    .fee-show .fee-detail-item.full {
        grid-column: 1 / -1;
    }

    .fee-show .fee-detail-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .fee-show .fee-detail-value {
        color: var(--text);
        font-size: 13px;
        font-weight: 650;
        line-height: 1.8;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .fee-show .fee-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--surface);
        color: var(--text);
        font-size: 12px;
        outline: none;
    }

    .fee-show .fee-control:focus {
        border-color: var(--fee-brand);
        box-shadow: 0 0 0 3px rgba(13,148,136,.12);
    }

    .fee-show .fee-control::placeholder {
        color: var(--text-muted);
    }

    .fee-show .fee-control option {
        background: var(--surface);
        color: var(--text);
    }

    .fee-show .fee-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
    }

    .fee-show .fee-hint {
        display: block;
        margin-top: 6px;
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .fee-show .fee-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .fee-show .fee-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        text-align: right;
    }

    .fee-show .fee-table thead {
        background: var(--surface-2);
    }

    .fee-show .fee-table th {
        padding: 14px 13px;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .fee-show .fee-table td {
        padding: 14px 13px;
        color: var(--text);
        font-size: 12px;
        vertical-align: middle;
        border-bottom: 1px solid var(--border);
    }

    .fee-show .fee-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .fee-show .fee-table tbody tr:hover {
        background: var(--surface-2);
    }

    .fee-show .fee-table tfoot {
        background: var(--surface-2);
    }

    .fee-show .fee-table tfoot th {
        color: var(--text);
        font-size: 12px;
        border-top: 1px solid var(--border);
        border-bottom: 0;
    }

    .fee-show .fee-code {
        display: inline-block;
        padding: 4px 7px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface-2);
        color: var(--text);
        font-size: 11px;
    }

    .fee-show .fee-item-badge {
        display: inline-flex;
        padding: 5px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fee-show .badge-required {
        color: #0f766e;
        background: rgba(13,148,136,.12);
    }

    .fee-show .badge-optional {
        color: #0369a1;
        background: rgba(14,165,233,.12);
    }

    .fee-show .badge-active {
        color: #15803d;
        background: rgba(34,197,94,.12);
    }

    .fee-show .badge-inactive {
        color: var(--text-muted);
        background: var(--surface-2);
        border: 1px solid var(--border);
    }

    .fee-show .fee-empty {
        padding: 45px 15px;
        text-align: center;
        color: var(--text-muted);
    }

    .fee-show .fee-warning {
        padding: 14px 16px;
        border: 1px solid rgba(217,119,6,.3);
        border-radius: 9px;
        background: rgba(245,158,11,.08);
        color: var(--text);
        font-size: 12px;
        line-height: 1.9;
    }

    .fee-show .fee-action-area {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .fee-show .fee-alert {
        border-radius: 9px;
        padding: 13px 16px;
        font-size: 12px;
        line-height: 1.8;
    }

    .fee-show .fee-alert-success {
        border: 1px solid rgba(22,163,74,.3);
        background: rgba(34,197,94,.08);
        color: #15803d;
    }

    .fee-show .fee-alert-danger {
        border: 1px solid rgba(220,38,38,.3);
        background: rgba(239,68,68,.08);
        color: #dc2626;
    }

    .fee-show .fee-modal .modal-content {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .fee-show .fee-modal .modal-header,
    .fee-show .fee-modal .modal-footer {
        border-color: var(--border);
    }

    .fee-show .fee-modal .modal-header {
        padding: 17px 20px;
    }

    .fee-show .fee-modal .modal-body {
        padding: 20px;
    }

    .fee-show .fee-modal .btn-close {
        margin: 0;
    }

    .fee-show .fee-modal .form-check-label {
        color: var(--text);
        font-size: 12px;
    }

    .fee-show .fee-modal .form-check-input {
        float: right;
        margin-left: 8px;
        margin-right: 0;
    }

    .fee-show .fee-modal .modal-footer {
        padding: 14px 20px;
    }

    @media(max-width: 991px) {
        .fee-show .fee-summary-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width: 575px) {
        .fee-show .fee-summary-grid,
        .fee-show .fee-detail-grid {
            grid-template-columns: 1fr;
        }

        .fee-show .fee-detail-item.full {
            grid-column: auto;
        }

        .fee-show .fee-card-body {
            padding: 16px;
        }

        .fee-show .fee-card-header {
            padding: 15px 16px;
        }

        .fee-show .fee-summary-item {
            padding: 14px;
        }

        .fee-show .fee-page-actions {
            width: 100%;
        }

        .fee-show .fee-page-actions a {
            flex: 1;
        }
    }
</style>

<div class="fee-show mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:py-8" dir="rtl">

    @php
        $isDraft = $feeSchedule->status === 'draft';
        $isApproved = $feeSchedule->status === 'approved';
        $totalAmount = $feeSchedule->items->where('is_active', true)->sum('amount');
    @endphp

    {{-- Page header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs text-[var(--text-muted)]">
                <a href="{{ route('registrar.fee-schedules.index') }}" class="hover:text-brand-700">
                    لوائح الرسوم
                </a>
                <i class="bi bi-chevron-left text-[10px]"></i>
                <span class="text-[var(--text)]">تفاصيل اللائحة</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">
                تفاصيل لائحة الرسوم
            </h1>

            <p class="mt-2 text-sm text-[var(--text-muted)]">
                {{ $feeSchedule->title }}
                <span class="mx-1">·</span>
                الإصدار {{ $feeSchedule->version }}
            </p>
        </div>

        <div class="fee-page-actions flex flex-wrap gap-2">
            <a href="{{ route('registrar.fee-schedules.index') }}"
               class="fee-button fee-button-secondary">
                <i class="bi bi-arrow-right"></i>
                العودة للقائمة
            </a>

            @if($isDraft)
                <a href="{{ route('registrar.fee-schedules.edit', $feeSchedule) }}"
                   class="fee-button fee-button-primary">
                    <i class="bi bi-pencil"></i>
                    تعديل بيانات اللائحة
                </a>
            @endif
        </div>
    </div>

    {{-- System messages --}}
    @if(session('success'))
        <div class="fee-alert fee-alert-success mb-4" role="alert">
            <i class="bi bi-check-circle ms-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fee-alert fee-alert-danger mb-4" role="alert">
            <i class="bi bi-exclamation-circle ms-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="fee-alert fee-alert-danger mb-4" role="alert">
            <strong>يرجى مراجعة البيانات التالية:</strong>
            <ul class="mb-0 mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Schedule status --}}
    <div class="fee-status-panel status-{{ $feeSchedule->status }} mb-5">
        <div>
            <h2 class="text-sm font-bold text-[var(--text)]">
                @if($isDraft)
                    هذه اللائحة مسودة ولم يتم اعتمادها بعد.
                @elseif($isApproved)
                    هذه اللائحة معتمدة.
                @else
                    هذا إصدار سابق تم استبداله بإصدار أحدث.
                @endif
            </h2>

            <p class="fee-status-description">
                @if($isDraft)
                    يمكنك إضافة البنود وتعديلها ومراجعتها قبل الاعتماد.
                @elseif($isApproved)
                    لا يمكن تعديل بنود هذا الإصدار بعد اعتماده.
                @else
                    هذا الإصدار محفوظ للأرشفة والاطلاع، ويمكن إنشاء إصدار جديد منه.
                @endif
            </p>
        </div>

        @if($isDraft)
            <span class="fee-status-badge status-badge-draft">
                <i class="bi bi-pencil-square"></i>
                مسودة
            </span>
        @elseif($isApproved)
            <span class="fee-status-badge status-badge-approved">
                <i class="bi bi-patch-check"></i>
                معتمدة
            </span>
        @else
            <span class="fee-status-badge status-badge-superseded">
                <i class="bi bi-archive"></i>
                إصدار سابق
            </span>
        @endif
    </div>

    {{-- Summary --}}
    <div class="fee-summary-grid mb-5">

        <div class="fee-summary-item">
            <span class="fee-summary-label">البرنامج الأكاديمي</span>
            <div class="fee-summary-value">
                {{ $feeSchedule->batch?->program?->name ?? '—' }}
            </div>
        </div>

        <div class="fee-summary-item">
            <span class="fee-summary-label">الدفعة الدراسية</span>
            <div class="fee-summary-value">
                {{ $feeSchedule->batch?->name ?? '—' }}
            </div>
            @if($feeSchedule->batch?->code)
                <span class="fee-summary-note">
                    رمز الدفعة: {{ $feeSchedule->batch->code }}
                </span>
            @endif
        </div>

        <div class="fee-summary-item">
            <span class="fee-summary-label">رقم الإصدار</span>
            <div class="fee-summary-value">
                الإصدار {{ $feeSchedule->version }}
            </div>
        </div>

        <div class="fee-summary-item">
            <span class="fee-summary-label">إجمالي البنود النشطة</span>
            <div class="fee-summary-value fee-summary-amount">
                {{ number_format($totalAmount, 2) }}
            </div>
            <span class="fee-summary-note">
                مجموع البنود النشطة، الإلزامية والاختيارية.
            </span>
            <span class="fee-summary-note">
                لا يمثل بالضرورة إجمالي الرسوم الإلزامية.
            </span>
        </div>

    </div>

    {{-- Schedule information --}}
    <section class="fee-card mb-5">
        <div class="fee-card-header">
            <div class="flex items-center gap-3">
                <div class="fee-heading-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[var(--text)]">
                        معلومات اللائحة
                    </h2>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        البيانات الأساسية وتفاصيل السريان والاعتماد.
                    </p>
                </div>
            </div>
        </div>

        <div class="fee-card-body">
            <div class="fee-detail-grid">

                <div class="fee-detail-item">
                    <span class="fee-detail-label">عنوان اللائحة</span>
                    <div class="fee-detail-value">{{ $feeSchedule->title }}</div>
                </div>

                <div class="fee-detail-item">
                    <span class="fee-detail-label">تاريخ الإنشاء</span>
                    <div class="fee-detail-value">
                        {{ $feeSchedule->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </div>
                </div>

                <div class="fee-detail-item">
                    <span class="fee-detail-label">بداية السريان</span>
                    <div class="fee-detail-value">
                        {{ $feeSchedule->effective_from?->format('Y-m-d') ?? 'غير محدد' }}
                    </div>
                </div>

                <div class="fee-detail-item">
                    <span class="fee-detail-label">نهاية السريان</span>
                    <div class="fee-detail-value">
                        {{ $feeSchedule->effective_until?->format('Y-m-d') ?? 'غير محدد' }}
                    </div>
                </div>

                @if($isApproved)
                    <div class="fee-detail-item">
                        <span class="fee-detail-label">اعتمدت بواسطة</span>
                        <div class="fee-detail-value">
                            {{ $feeSchedule->approver?->name ?? '—' }}
                        </div>
                    </div>

                    <div class="fee-detail-item">
                        <span class="fee-detail-label">تاريخ الاعتماد</span>
                        <div class="fee-detail-value">
                            {{ $feeSchedule->approved_at?->format('Y-m-d H:i') ?? '—' }}
                        </div>
                    </div>
                @endif

                @if($feeSchedule->notes)
                    <div class="fee-detail-item full">
                        <span class="fee-detail-label">الملاحظات</span>
                        <div class="fee-detail-value">{{ $feeSchedule->notes }}</div>
                    </div>
                @endif

            </div>
        </div>
    </section>

    {{-- Add fee item --}}
    @if($isDraft)
        <section class="fee-card mb-5">
            <div class="fee-card-header">
                <div class="flex items-center gap-3">
                    <div class="fee-heading-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-[var(--text)]">
                            إضافة بند رسوم
                        </h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            أضف بنداً جديداً إلى مسودة اللائحة.
                        </p>
                    </div>
                </div>
            </div>

            <div class="fee-card-body">
                <form method="POST"
                      action="{{ route('registrar.fee-schedules.items.store', $feeSchedule) }}">
                    @csrf

                    <div class="grid grid-cols-1 gap-x-5 gap-y-4 md:grid-cols-2">

                        <div>
                            <label class="fee-label">
                                اسم البند <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="fee-control"
                                   maxlength="150"
                                   placeholder="مثال: الرسوم الدراسية"
                                   required>
                        </div>

                        <div>
                            <label class="fee-label">
                                رمز البند <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   name="code"
                                   value="{{ old('code') }}"
                                   class="fee-control"
                                   maxlength="50"
                                   placeholder="مثال: TUITION"
                                   required>
                            <span class="fee-hint">
                                يجب أن يكون الرمز فريداً داخل اللائحة.
                            </span>
                        </div>

                        <div>
                            <label class="fee-label">
                                المبلغ <span class="text-red-600">*</span>
                            </label>
                            <input type="number"
                                   name="amount"
                                   value="{{ old('amount') }}"
                                   class="fee-control"
                                   min="0.01"
                                   max="9999999999.99"
                                   step="0.01"
                                   required>
                        </div>

                        <div>
                            <label class="fee-label">ترتيب العرض</label>
                            <input type="number"
                                   name="sort_order"
                                   value="{{ old('sort_order', 0) }}"
                                   class="fee-control"
                                   min="0"
                                   max="65535">
                        </div>

                        <div class="md:col-span-2">
                            <label class="fee-label">وصف البند</label>
                            <textarea name="description"
                                      rows="3"
                                      class="fee-control"
                                      placeholder="وصف اختياري للبند...">{{ old('description') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="inline-flex cursor-pointer items-center gap-3 text-sm font-semibold text-[var(--text)]">
                                <input type="checkbox"
                                       name="is_required"
                                       value="1"
                                       class="size-4 accent-teal-700"
                                       id="is_required"
                                       @checked(old('is_required', true))>
                                بند إلزامي
                            </label>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="fee-button fee-button-primary">
                                <i class="bi bi-plus-lg"></i>
                                إضافة البند
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </section>
    @endif

    {{-- Fee items table --}}
    <section class="fee-card mb-5">
        <div class="fee-card-header">
            <div class="flex items-center gap-3">
                <div class="fee-heading-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[var(--text)]">
                        بنود الرسوم
                    </h2>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        تفاصيل المبالغ وتصنيف وحالة كل بند.
                    </p>
                </div>
            </div>

            <span class="rounded-lg border border-[var(--border)] bg-[var(--surface-2)] px-3 py-2 text-xs font-bold text-[var(--text)]">
                {{ $feeSchedule->items->count() }} بند
            </span>
        </div>

        <div class="fee-table-wrap">
            <table class="fee-table">
                <thead>
                    <tr>
                        <th class="px-4">#</th>
                        <th>اسم البند</th>
                        <th>الرمز</th>
                        <th>المبلغ</th>
                        <th>نوع البند</th>
                        <th>الحالة</th>
                        @if($isDraft)
                            <th class="text-center">الإجراءات</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($feeSchedule->items as $index => $item)
                        <tr>
                            <td class="px-4">{{ $index + 1 }}</td>

                            <td>
                                <div class="font-bold">{{ $item->name }}</div>
                                @if($item->description)
                                    <div class="mt-1 text-xs leading-5 text-[var(--text-muted)]">
                                        {{ $item->description }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <code class="fee-code">{{ $item->code }}</code>
                            </td>

                            <td class="font-bold tabular-nums">
                                {{ number_format((float) $item->amount, 2) }}
                            </td>

                            <td>
                                @if($item->is_required)
                                    <span class="fee-item-badge badge-required">إلزامي</span>
                                @else
                                    <span class="fee-item-badge badge-optional">اختياري</span>
                                @endif
                            </td>

                            <td>
                                @if($item->is_active)
                                    <span class="fee-item-badge badge-active">نشط</span>
                                @else
                                    <span class="fee-item-badge badge-inactive">غير نشط</span>
                                @endif
                            </td>

                            @if($isDraft)
                                <td>
                                    <div class="flex flex-wrap items-center justify-center gap-2">

                                        <button type="button"
                                                class="fee-button fee-button-secondary !min-h-8 !px-3 !py-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editItem{{ $item->id }}"
                                                title="تعديل البند">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('registrar.fee-schedules.items.destroy', [$feeSchedule, $item]) }}"
                                              onsubmit="return confirm('هل تريد حذف هذا البند من المسودة؟');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="fee-button fee-button-danger !min-h-8 !px-3 !py-1"
                                                    title="حذف البند">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isDraft ? 7 : 6 }}">
                                <div class="fee-empty">
                                    <i class="bi bi-receipt text-3xl"></i>
                                    <h3 class="mt-3 text-sm font-bold text-[var(--text)]">
                                        لا توجد بنود رسوم
                                    </h3>
                                    <p class="mt-2 text-xs">
                                        أضف بنود الرسوم لهذه اللائحة.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($feeSchedule->items->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="3" class="px-4">
                                إجمالي البنود النشطة
                            </th>
                            <th class="font-bold tabular-nums">
                                {{ number_format($totalAmount, 2) }}
                            </th>
                            <th colspan="{{ $isDraft ? 3 : 2 }}"></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

    {{-- Edit item modals --}}
    @if($isDraft)
        @foreach($feeSchedule->items as $item)
            <div class="modal fade fee-modal"
                 id="editItem{{ $item->id }}"
                 tabindex="-1"
                 aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" dir="rtl">

                        <form method="POST"
                              action="{{ route('registrar.fee-schedules.items.update', [$feeSchedule, $item]) }}">
                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title text-sm font-bold">
                                    تعديل بند الرسوم
                                </h5>
                                <button type="button"
                                        class="btn-close ms-0"
                                        data-bs-dismiss="modal"
                                        aria-label="إغلاق"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-4">
                                    <label class="fee-label">اسم البند</label>
                                    <input type="text"
                                           name="name"
                                           value="{{ $item->name }}"
                                           class="fee-control"
                                           maxlength="150"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="fee-label">رمز البند</label>
                                    <input type="text"
                                           name="code"
                                           value="{{ $item->code }}"
                                           class="fee-control"
                                           maxlength="50"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="fee-label">المبلغ</label>
                                    <input type="number"
                                           name="amount"
                                           value="{{ $item->amount }}"
                                           class="fee-control"
                                           min="0.01"
                                           max="9999999999.99"
                                           step="0.01"
                                           required>
                                </div>

                                <div class="mb-4">
                                    <label class="fee-label">ترتيب العرض</label>
                                    <input type="number"
                                           name="sort_order"
                                           value="{{ $item->sort_order }}"
                                           class="fee-control"
                                           min="0"
                                           max="65535">
                                </div>

                                <div class="mb-4">
                                    <label class="fee-label">الوصف</label>
                                    <textarea name="description"
                                              rows="3"
                                              class="fee-control">{{ $item->description }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="inline-flex items-center gap-3 text-sm font-semibold">
                                        <input type="checkbox"
                                               name="is_required"
                                               value="1"
                                               class="size-4 accent-teal-700"
                                               id="required{{ $item->id }}"
                                               @checked($item->is_required)>
                                        بند إلزامي
                                    </label>
                                </div>

                                <div>
                                    <label class="inline-flex items-center gap-3 text-sm font-semibold">
                                        <input type="checkbox"
                                               name="is_active"
                                               value="1"
                                               class="size-4 accent-teal-700"
                                               id="active{{ $item->id }}"
                                               @checked($item->is_active)>
                                        بند نشط
                                    </label>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button"
                                        class="fee-button fee-button-secondary"
                                        data-bs-dismiss="modal">
                                    إلغاء
                                </button>

                                <button type="submit" class="fee-button fee-button-primary">
                                    <i class="bi bi-check-lg"></i>
                                    حفظ التعديلات
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- Approval and version actions --}}
    <section class="fee-card mb-5">
        <div class="fee-card-header">
            <div class="flex items-center gap-3">
                <div class="fee-heading-icon">
                    <i class="bi bi-gear"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[var(--text)]">
                        إجراءات اللائحة
                    </h2>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        إجراءات الاعتماد وإدارة إصدارات اللائحة.
                    </p>
                </div>
            </div>
        </div>

        <div class="fee-card-body">
            @if($isDraft)

                <div class="fee-warning mb-4">
                    <i class="bi bi-exclamation-triangle ms-1"></i>
                    راجع جميع بنود الرسوم قبل الاعتماد. بعد الاعتماد لن يمكن تعديل هذا الإصدار،
                    وسيتم الاحتفاظ به كسجل رسمي.
                </div>

                <form method="POST"
                      action="{{ route('registrar.fee-schedules.approve', $feeSchedule) }}"
                      onsubmit="return confirm('هل أنت متأكد من اعتماد لائحة الرسوم؟ لن يمكن تعديل هذا الإصدار بعد الاعتماد.');">
                    @csrf

                    <button type="submit"
                            class="fee-button fee-button-primary"
                            @disabled($feeSchedule->items->where('is_active', true)->isEmpty())>
                        <i class="bi bi-patch-check"></i>
                        اعتماد لائحة الرسوم
                    </button>
                </form>

                @if($feeSchedule->items->where('is_active', true)->isEmpty())
                    <p class="mt-3 text-xs font-semibold text-red-600">
                        يجب إضافة بند نشط واحد على الأقل قبل اعتماد اللائحة.
                    </p>
                @endif

            @else

                <p class="mb-4 text-xs leading-7 text-[var(--text-muted)]">
                    يمكنك إنشاء إصدار جديد من هذه اللائحة عند الحاجة إلى تعديل الرسوم.
                    سيحتفظ النظام بالإصدار الحالي وسجله.
                </p>

                <form method="POST"
                      action="{{ route('registrar.fee-schedules.new-version', $feeSchedule) }}"
                      onsubmit="return confirm('سيتم إنشاء مسودة إصدار جديد ونسخ بنود هذه اللائحة إليه. هل تريد المتابعة؟');">
                    @csrf

                    <button type="submit" class="fee-button fee-button-primary">
                        <i class="bi bi-files"></i>
                        إنشاء إصدار جديد
                    </button>
                </form>

            @endif
        </div>
    </section>

</div>
@endsection
