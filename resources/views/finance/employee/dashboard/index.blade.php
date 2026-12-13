
@extends('layouts.app')

@section('title', 'لوحة موظف المالية')

@section('content')
<div class="container-fluid py-4">

    {{-- عنوان الصفحة --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">لوحة موظف المالية</h4>
            <p class="text-muted mb-0">ملخص عمليات التحصيل والفواتير والمبالغ المستحقة.</p>
        </div>

        <a href="{{ route('finance.employee.payments.create') }}"
           class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            تسجيل دفعة جديدة
        </a>
    </div>

    {{-- الإحصائيات --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">الفواتير غير المدفوعة</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($stats['unpaid_invoices']) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-receipt text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">الفواتير المدفوعة جزئياً</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($stats['partial_invoices']) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-hourglass-split text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">عدد عمليات تحصيلي</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($stats['payments_count']) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-wallet2 text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">إجمالي ما حصلته</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($stats['payments_total'], 2) }}
                            </h3>
                            <small class="text-muted">
                                {{ $currencySymbol ?: $currency }}
                            </small>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-cash-stack text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- المبالغ المتبقية --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1">إجمالي المبالغ المتبقية على الطلاب</h6>
                <p class="text-muted mb-0">إجمالي المتبقي في الفواتير غير الملغاة.</p>
            </div>

            <div class="text-end">
                <h3 class="fw-bold text-danger mb-0">
                    {{ number_format($stats['outstanding_total'], 2) }}
                </h3>
                <small class="text-muted">
                    {{ $currencySymbol ?: $currency }}
                </small>
            </div>
        </div>
    </div>

    {{-- اختصارات العمل --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <a href="{{ route('finance.employee.invoices.index') }}"
               class="card border-0 shadow-sm h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-receipt text-success fs-3"></i>
                    <div>
                        <h6 class="fw-bold text-body mb-1">الفواتير</h6>
                        <small class="text-muted">البحث عن فواتير الطلاب ومراجعة تفاصيلها</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('finance.employee.payments.index') }}"
               class="card border-0 shadow-sm h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-list-check text-success fs-3"></i>
                    <div>
                        <h6 class="fw-bold text-body mb-1">سجل التحصيلات</h6>
                        <small class="text-muted">استعراض عمليات الدفع والإيصالات</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('finance.employee.payments.create') }}"
               class="card border-0 shadow-sm h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-plus-circle text-success fs-3"></i>
                    <div>
                        <h6 class="fw-bold text-body mb-1">تسجيل دفعة</h6>
                        <small class="text-muted">تسجيل تحصيل جديد لطالب</small>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- آخر عمليات التحصيل --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="fw-bold mb-0">آخر عمليات التحصيل التي نفذتها</h5>

                <a href="{{ route('finance.employee.payments.index') }}"
                   class="btn btn-sm btn-outline-success">
                    عرض جميع التحصيلات
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">رقم الإيصال</th>
                            <th>الطالب</th>
                            <th>رقم الفاتورة</th>
                            <th>المبلغ</th>
                            <th>تاريخ الدفع</th>
                            <th>طريقة الدفع</th>
                            <th class="text-center">التفاصيل</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentPayments as $payment)
                            <tr>
                                <td class="px-3">
                                    {{ $payment->receipt_number ?? $payment->id }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $payment->invoice?->student?->user?->name ?? 'غير متوفر' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $payment->invoice?->student?->student_number ?? '' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $payment->invoice?->invoice_number ?? '—' }}
                                </td>

                                <td class="fw-bold text-success">
                                    {{ number_format((float) $payment->amount, 2) }}
                                    <small class="text-muted">{{ $currencySymbol ?: $currency }}</small>
                                </td>

                                <td>
                                    {{ $payment->payment_date?->format('Y-m-d') ?? $payment->payment_date }}
                                </td>

                                <td>
                                    @php
                                        $method = $payment->method instanceof \BackedEnum
                                            ? $payment->method->value
                                            : $payment->method;
                                    @endphp

                                    {{ $method ?: '—' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('finance.employee.payments.show', $payment) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        عرض
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    لا توجد عمليات تحصيل مسجلة باسمك حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
