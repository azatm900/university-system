
@extends('layouts.app')

@section('title', 'تفاصيل لائحة الرسوم')

@section('content')

<style>
    .fee-schedules-page {
        --fee-border: var(--bs-border-color);
        --fee-muted: var(--bs-secondary-color);
        --fee-brand: var(--color-brand-800);
    }

    /* الأزرار */
    .fee-schedules-page .btn:not(.btn-close) {
        box-shadow: none;
        border-radius: .45rem;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .fee-schedules-page .btn-primary,
    .fee-schedules-page .btn-success {
        background: var(--color-brand-800);
        border-color: var(--color-brand-800);
        color: #fff;
    }

    .fee-schedules-page .btn-primary:hover,
    .fee-schedules-page .btn-success:hover {
        background: var(--color-brand-900);
        border-color: var(--color-brand-900);
        color: #fff;
    }

    .fee-schedules-page .btn-outline-primary {
        color: var(--color-brand-800);
        border-color: var(--color-brand-800);
    }

    .fee-schedules-page .btn-outline-primary:hover {
        background: var(--color-brand-800);
        border-color: var(--color-brand-800);
        color: #fff;
    }

    .fee-schedules-page .btn:focus-visible {
        outline: 2px solid var(--color-brand-700);
        outline-offset: 2px;
        box-shadow: none;
    }

    .fee-schedules-page .pagination .page-item.active .page-link {
        background: var(--color-brand-800);
        border-color: var(--color-brand-800);
        color: #fff;
    }

    .fee-schedules-page .pagination .page-link {
        color: var(--color-brand-800);
    }

    /* رأس الصفحة */
    .fee-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .fee-page-header h2 {
        font-size: 1.45rem;
        font-weight: 750;
        margin-bottom: .35rem;
    }

    .fee-page-subtitle {
        color: var(--fee-muted);
        font-size: .9rem;
        margin: 0;
    }

    /* حالة اللائحة */
    .fee-status-panel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1rem 1.2rem;
        border: 1px solid var(--fee-border);
        border-right: 4px solid var(--fee-brand);
        border-radius: .55rem;
        margin-bottom: 1.25rem;
        background: var(--bs-body-bg);
    }

    .fee-status-panel.status-draft {
        border-right-color: var(--bs-warning);
    }

    .fee-status-panel.status-approved {
        border-right-color: var(--bs-success);
    }

    .fee-status-panel.status-superseded {
        border-right-color: var(--bs-secondary);
    }

    .fee-status-title {
        font-weight: 700;
        margin-bottom: .25rem;
    }

    .fee-status-description {
        color: var(--fee-muted);
        font-size: .85rem;
        margin: 0;
    }

    /* شبكة ملخص اللائحة */
    .fee-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .85rem;
        margin-bottom: 1.5rem;
    }

    .fee-summary-card {
        min-width: 0;
        border: 1px solid var(--fee-border);
        border-radius: .55rem;
        background: var(--bs-body-bg);
        padding: 1rem 1.1rem;
    }

    .fee-summary-label {
        display: block;
        color: var(--fee-muted);
        font-size: .8rem;
        font-weight: 500;
        margin-bottom: .55rem;
    }

    .fee-summary-value {
        color: var(--bs-body-color);
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .fee-summary-value.amount {
        font-size: 1.35rem;
        font-variant-numeric: tabular-nums;
    }

    .fee-summary-note {
        display: block;
        color: var(--fee-muted);
        font-size: .75rem;
        line-height: 1.6;
        margin-top: .35rem;
    }

    /* أقسام الصفحة */
    .fee-section {
        background: var(--bs-body-bg);
        border: 1px solid var(--fee-border);
        border-radius: .6rem;
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .fee-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: .75rem;
        padding: .9rem 1.15rem;
        border-bottom: 1px solid var(--fee-border);
    }

    .fee-section-title {
        font-size: 1rem;
        font-weight: 700;
        margin: 0;
    }

    .fee-section-body {
        padding: 1.15rem;
    }

    /* تفاصيل المعلومات */
    .fee-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 2rem;
        row-gap: 1.25rem;
    }

    .fee-detail-item {
        min-width: 0;
    }

    .fee-detail-label {
        display: block;
        color: var(--fee-muted);
        font-size: .8rem;
        margin-bottom: .3rem;
    }

    .fee-detail-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .fee-detail-item.full-width {
        grid-column: 1 / -1;
    }

    /* النماذج */
    .fee-schedules-page .form-label {
        font-size: .88rem;
    }

    .fee-schedules-page .form-control,
    .fee-schedules-page .form-select {
        min-height: 42px;
    }

    .fee-schedules-page textarea.form-control {
        min-height: auto;
    }

    /* جدول البنود */
    .fee-items-table {
        margin-bottom: 0;
        min-width: 760px;
    }

    .fee-items-table thead th {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: .82rem;
        font-weight: 650;
        white-space: nowrap;
        padding: .85rem .75rem;
    }

    .fee-items-table tbody td {
        padding: .85rem .75rem;
    }

    .fee-items-table tfoot th {
        padding: .9rem .75rem;
    }

    .fee-schedules-page .empty-items {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--fee-muted);
    }

    /* إجراءات اللائحة */
    .fee-action-warning {
        padding: .85rem 1rem;
        border: 1px solid var(--bs-warning-border-subtle);
        border-radius: .45rem;
        background: var(--bs-warning-bg-subtle);
        color: var(--bs-body-color);
        font-size: .87rem;
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    @media (max-width: 991.98px) {
        .fee-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .fee-summary-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: .65rem;
        }

        .fee-summary-card {
            padding: .9rem 1rem;
        }

        .fee-details-grid {
            grid-template-columns: minmax(0, 1fr);
            row-gap: 1rem;
        }

        .fee-detail-item.full-width {
            grid-column: auto;
        }

        .fee-page-header {
            align-items: flex-start;
        }

        .fee-page-header h2 {
            font-size: 1.25rem;
        }

        .fee-section-body {
            padding: .9rem;
        }
    }
</style>

<div class="container-fluid py-4 fee-schedules-page" dir="rtl">

    @php
        $isDraft = $feeSchedule->status === 'draft';
        $isApproved = $feeSchedule->status === 'approved';
        $totalAmount = $feeSchedule->items->where('is_active', true)->sum('amount');
    @endphp

    {{-- رأس الصفحة --}}
    <div class="fee-page-header">
        <div>
            <h2>تفاصيل لائحة الرسوم</h2>
            <p class="fee-page-subtitle">
                {{ $feeSchedule->title }}
                — الإصدار {{ $feeSchedule->version }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('registrar.fee-schedules.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right me-1"></i>
                العودة للوائح
            </a>

            @if($isDraft)
                <a href="{{ route('registrar.fee-schedules.edit', $feeSchedule) }}"
                   class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i>
                    تعديل بيانات اللائحة
                </a>
            @endif
        </div>
    </div>

    {{-- رسائل النظام --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>يرجى مراجعة البيانات التالية:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- حالة اللائحة --}}
    <div class="fee-status-panel {{ $isDraft ? 'status-draft' : ($isApproved ? 'status-approved' : 'status-superseded') }}">
        <div>
            <div class="fee-status-title">
                @if($isDraft)
                    هذه اللائحة مسودة ولم يتم اعتمادها بعد.
                @elseif($isApproved)
                    هذه اللائحة معتمدة.
                @else
                    هذا إصدار سابق تم استبداله بإصدار أحدث.
                @endif
            </div>

            <p class="fee-status-description">
                @if($isDraft)
                    يمكنك إضافة البنود وتعديلها قبل الاعتماد.
                @elseif($isApproved)
                    لا يمكن تعديل بنود هذا الإصدار بعد اعتماده.
                @else
                    للاطلاع والأرشفة فقط، ويمكن إنشاء إصدار جديد منها.
                @endif
            </p>
        </div>

        @if($isDraft)
            <span class="badge bg-warning text-dark px-3 py-2">مسودة</span>
        @elseif($isApproved)
            <span class="badge bg-success px-3 py-2">معتمدة</span>
        @else
            <span class="badge bg-secondary px-3 py-2">إصدار سابق</span>
        @endif
    </div>

    {{-- ملخص بيانات اللائحة --}}
    <div class="fee-summary-grid">

        <div class="fee-summary-card">
            <span class="fee-summary-label">البرنامج الأكاديمي</span>
            <div class="fee-summary-value">
                {{ $feeSchedule->batch?->program?->name ?? '—' }}
            </div>
        </div>

        <div class="fee-summary-card">
            <span class="fee-summary-label">الدفعة الدراسية</span>
            <div class="fee-summary-value">
                {{ $feeSchedule->batch?->name ?? '—' }}
            </div>
            @if($feeSchedule->batch?->code)
                <small class="fee-summary-note">
                    {{ $feeSchedule->batch->code }}
                </small>
            @endif
        </div>

        <div class="fee-summary-card">
            <span class="fee-summary-label">رقم الإصدار</span>
            <div class="fee-summary-value">
                الإصدار {{ $feeSchedule->version }}
            </div>
        </div>

        <div class="fee-summary-card">
            <span class="fee-summary-label">إجمالي البنود النشطة</span>
            <div class="fee-summary-value amount">
                {{ number_format($totalAmount, 2) }}
            </div>
            <small class="fee-summary-note">
                مجموع البنود النشطة، الإلزامية والاختيارية.
            </small>
            <small class="fee-summary-note">
                لا يمثل بالضرورة إجمالي الرسوم الإلزامية.
            </small>
        </div>

    </div>

    {{-- معلومات اللائحة --}}
    <section class="fee-section">
        <div class="fee-section-header">
            <h5 class="fee-section-title">معلومات اللائحة</h5>
        </div>

        <div class="fee-section-body">
            <div class="fee-details-grid">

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
                    <div class="fee-detail-item full-width">
                        <span class="fee-detail-label">الملاحظات</span>
                        <div class="fee-detail-value">{{ $feeSchedule->notes }}</div>
                    </div>
                @endif

            </div>
        </div>
    </section>

    {{-- إضافة بند رسوم --}}
    @if($isDraft)
        <section class="fee-section">
            <div class="fee-section-header">
                <h5 class="fee-section-title">
                    <i class="bi bi-plus-circle me-1"></i>
                    إضافة بند رسوم
                </h5>
            </div>

            <div class="fee-section-body">
                <form method="POST"
                      action="{{ route('registrar.fee-schedules.items.store', $feeSchedule) }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">
                                اسم البند <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control"
                                   maxlength="150"
                                   placeholder="مثال: الرسوم الدراسية"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">
                                رمز البند <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="code"
                                   value="{{ old('code') }}"
                                   class="form-control"
                                   maxlength="50"
                                   placeholder="مثال: TUITION"
                                   required>
                            <small class="text-muted">يجب أن يكون الرمز فريداً داخل اللائحة.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">
                                المبلغ <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="amount"
                                   value="{{ old('amount') }}"
                                   class="form-control"
                                   min="0.01"
                                   max="9999999999.99"
                                   step="0.01"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">ترتيب العرض</label>
                            <input type="number"
                                   name="sort_order"
                                   value="{{ old('sort_order', 0) }}"
                                   class="form-control"
                                   min="0"
                                   max="65535">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">وصف البند</label>
                            <textarea name="description"
                                      rows="2"
                                      class="form-control"
                                      placeholder="وصف اختياري للبند...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="is_required"
                                       value="1"
                                       class="form-check-input"
                                       id="is_required"
                                       @checked(old('is_required', true))>
                                <label class="form-check-label fw-semibold" for="is_required">
                                    بند إلزامي
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-1"></i>
                                إضافة البند
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </section>
    @endif

    {{-- جدول بنود الرسوم --}}
    <section class="fee-section">
        <div class="fee-section-header">
            <h5 class="fee-section-title">بنود الرسوم</h5>
            <span class="badge bg-primary">
                {{ $feeSchedule->items->count() }} بند
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle fee-items-table">
                <thead>
                    <tr>
                        <th class="px-3">#</th>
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
                            <td class="px-3">{{ $index + 1 }}</td>

                            <td>
                                <div class="fw-semibold">{{ $item->name }}</div>
                                @if($item->description)
                                    <small class="text-muted">{{ $item->description }}</small>
                                @endif
                            </td>

                            <td>
                                <code>{{ $item->code }}</code>
                            </td>

                            <td class="fw-bold">
                                {{ number_format((float) $item->amount, 2) }}
                            </td>

                            <td>
                                @if($item->is_required)
                                    <span class="badge bg-primary">إلزامي</span>
                                @else
                                    <span class="badge bg-info text-dark">اختياري</span>
                                @endif
                            </td>

                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-secondary">غير نشط</span>
                                @endif
                            </td>

                            @if($isDraft)
                                <td class="text-center">
                                    <div class="d-flex justify-content-center flex-wrap gap-1">

                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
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
                                                    class="btn btn-sm btn-outline-danger"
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
                                <div class="empty-items">
                                    <i class="bi bi-receipt fs-2"></i>
                                    <h6 class="fw-bold mt-3">لا توجد بنود رسوم</h6>
                                    <p class="small mb-0">
                                        أضف بنود الرسوم لهذه اللائحة.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($feeSchedule->items->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="px-3">إجمالي البنود النشطة</th>
                            <th class="fw-bold">
                                {{ number_format($totalAmount, 2) }}
                            </th>
                            <th colspan="{{ $isDraft ? 3 : 2 }}"></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>

    {{-- نوافذ تعديل البنود --}}
    @if($isDraft)
        @foreach($feeSchedule->items as $item)
            <div class="modal fade"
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
                                <h5 class="modal-title fw-bold">تعديل بند الرسوم</h5>
                                <button type="button"
                                        class="btn-close ms-0"
                                        data-bs-dismiss="modal"
                                        aria-label="إغلاق"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">اسم البند</label>
                                    <input type="text"
                                           name="name"
                                           value="{{ $item->name }}"
                                           class="form-control"
                                           maxlength="150"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">رمز البند</label>
                                    <input type="text"
                                           name="code"
                                           value="{{ $item->code }}"
                                           class="form-control"
                                           maxlength="50"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">المبلغ</label>
                                    <input type="number"
                                           name="amount"
                                           value="{{ $item->amount }}"
                                           class="form-control"
                                           min="0.01"
                                           max="9999999999.99"
                                           step="0.01"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">ترتيب العرض</label>
                                    <input type="number"
                                           name="sort_order"
                                           value="{{ $item->sort_order }}"
                                           class="form-control"
                                           min="0"
                                           max="65535">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">الوصف</label>
                                    <textarea name="description"
                                              rows="2"
                                              class="form-control">{{ $item->description }}</textarea>
                                </div>

                                <div class="form-check mb-2">
                                    <input type="checkbox"
                                           name="is_required"
                                           value="1"
                                           class="form-check-input"
                                           id="required{{ $item->id }}"
                                           @checked($item->is_required)>
                                    <label class="form-check-label"
                                           for="required{{ $item->id }}">
                                        بند إلزامي
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox"
                                           name="is_active"
                                           value="1"
                                           class="form-check-input"
                                           id="active{{ $item->id }}"
                                           @checked($item->is_active)>
                                    <label class="form-check-label"
                                           for="active{{ $item->id }}">
                                        بند نشط
                                    </label>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-light border"
                                        data-bs-dismiss="modal">
                                    إلغاء
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    حفظ التعديلات
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- إجراءات الاعتماد والإصدار --}}
    <section class="fee-section">
        <div class="fee-section-header">
            <h5 class="fee-section-title">إجراءات اللائحة</h5>
        </div>

        <div class="fee-section-body">
            @if($isDraft)

                <div class="fee-action-warning">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    راجع جميع بنود الرسوم قبل الاعتماد. بعد الاعتماد لن يمكن تعديل هذا الإصدار،
                    وسيتم الاحتفاظ به كسجل رسمي.
                </div>

                <form method="POST"
                      action="{{ route('registrar.fee-schedules.approve', $feeSchedule) }}"
                      onsubmit="return confirm('هل أنت متأكد من اعتماد لائحة الرسوم؟ لن يمكن تعديل هذا الإصدار بعد الاعتماد.');">
                    @csrf

                    <button type="submit"
                            class="btn btn-success"
                            @disabled($feeSchedule->items->where('is_active', true)->isEmpty())>
                        <i class="bi bi-patch-check me-1"></i>
                        اعتماد لائحة الرسوم
                    </button>
                </form>

                @if($feeSchedule->items->where('is_active', true)->isEmpty())
                    <small class="text-danger d-block mt-2">
                        يجب إضافة بند نشط واحد على الأقل قبل اعتماد اللائحة.
                    </small>
                @endif

            @else

                <p class="text-muted mb-3">
                    يمكنك إنشاء إصدار جديد من هذه اللائحة عند الحاجة إلى تعديل الرسوم.
                    سيحتفظ النظام بالإصدار الحالي وسجلّه.
                </p>

                <form method="POST"
                      action="{{ route('registrar.fee-schedules.new-version', $feeSchedule) }}"
                      onsubmit="return confirm('سيتم إنشاء مسودة إصدار جديد ونسخ بنود هذه اللائحة إليه. هل تريد المتابعة؟');">
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-files me-1"></i>
                        إنشاء إصدار جديد
                    </button>
                </form>

            @endif
        </div>
    </section>

</div>
@endsection
