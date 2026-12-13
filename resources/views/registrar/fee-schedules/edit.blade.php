@extends('layouts.app')

@section('title', 'تعديل لائحة الرسوم')

@section('content')

<style>
    .fee-schedules-page .btn:not(.btn-close) {
        background: linear-gradient(180deg, var(--color-brand-800) 0%, var(--color-brand-900) 100%);
        border-color: var(--color-brand-900);
        color: #fff;
        box-shadow: 0 0.2rem 0.45rem rgba(0, 0, 0, 0.12);
    }

    .fee-schedules-page .btn:not(.btn-close):hover {
        background: linear-gradient(180deg, var(--color-brand-700) 0%, var(--color-brand-800) 100%);
        border-color: var(--color-brand-800);
        color: #fff;
        filter: brightness(1.04);
    }

    .fee-schedules-page .btn:not(.btn-close):focus-visible {
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.35), 0 0 0 0.35rem var(--color-brand-700);
    }

    .fee-schedules-page .btn:not(.btn-close):disabled,
    .fee-schedules-page .btn:not(.btn-close).disabled {
        opacity: 0.55;
        filter: none;
    }

    .fee-schedules-page .pagination .page-item.active .page-link {
        background: linear-gradient(180deg, var(--color-brand-800) 0%, var(--color-brand-900) 100%);
        border-color: var(--color-brand-900);
        color: #fff;
    }

    .fee-schedules-page .pagination .page-link {
        color: var(--color-brand-800);
    }
</style>
<div class="container-fluid py-4 fee-schedules-page" dir="rtl">

    {{-- رأس الصفحة --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">تعديل لائحة الرسوم</h2>
            <p class="text-muted mb-0">
                تعديل بيانات مسودة اللائحة رقم {{ $feeSchedule->version }}.
            </p>
        </div>

        <a href="{{ route('registrar.fee-schedules.show', $feeSchedule) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right me-1"></i>
            العودة إلى تفاصيل اللائحة
        </a>
    </div>

    {{-- رسائل التحقق --}}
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

    {{-- تنبيه المسودة --}}
    <div class="alert alert-warning border-0 shadow-sm">
        <i class="bi bi-info-circle me-1"></i>
        يمكنك تعديل بيانات هذه اللائحة لأنها ما زالت مسودة.
        لن تؤثر التعديلات على الفواتير السابقة.
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h5 class="fw-bold mb-0">بيانات اللائحة</h5>
                </div>

                <div class="card-body p-4">

                    {{-- معلومات الدفعة --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <div class="text-muted small mb-1">البرنامج والدفعة</div>
                        <div class="fw-bold">
                            {{ $feeSchedule->batch?->program?->name ?? '—' }}
                            — {{ $feeSchedule->batch?->name ?? '—' }}
                            ({{ $feeSchedule->batch?->admission_year ?? '—' }})
                        </div>
                        <small class="text-muted">
                            لا يمكن تغيير الدفعة المرتبطة بهذه اللائحة.
                        </small>
                    </div>

                    <form method="POST"
                          action="{{ route('registrar.fee-schedules.update', $feeSchedule) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                            {{-- عنوان اللائحة --}}
                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">
                                    عنوان لائحة الرسوم
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    id="title"
                                    value="{{ old('title', $feeSchedule->title) }}"
                                    class="form-control @error('title') is-invalid @enderror"
                                    maxlength="150"
                                    required
                                >

                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- بداية السريان --}}
                            <div class="col-12 col-md-6">
                                <label for="effective_from" class="form-label fw-semibold">
                                    تاريخ بداية السريان
                                </label>

                                <input
                                    type="date"
                                    name="effective_from"
                                    id="effective_from"
                                    value="{{ old('effective_from', $feeSchedule->effective_from?->format('Y-m-d')) }}"
                                    class="form-control @error('effective_from') is-invalid @enderror"
                                >

                                @error('effective_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- نهاية السريان --}}
                            <div class="col-12 col-md-6">
                                <label for="effective_until" class="form-label fw-semibold">
                                    تاريخ نهاية السريان
                                </label>

                                <input
                                    type="date"
                                    name="effective_until"
                                    id="effective_until"
                                    value="{{ old('effective_until', $feeSchedule->effective_until?->format('Y-m-d')) }}"
                                    class="form-control @error('effective_until') is-invalid @enderror"
                                >

                                @error('effective_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- تاريخ استحقاق الرسوم --}}
                            <div class="col-12 col-md-6">
                                <label for="due_date" class="form-label fw-semibold">
                                    تاريخ استحقاق الرسوم
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="due_date"
                                    id="due_date"
                                    value="{{ old('due_date', $feeSchedule->due_date?->format('Y-m-d')) }}"
                                    class="form-control @error('due_date') is-invalid @enderror"
                                >

                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="form-text">
                                    يجب تحديد تاريخ الاستحقاق قبل اعتماد اللائحة.
                                    وسيُستخدم عند إنشاء فواتير طلاب هذه الدفعة.
                                </div>
                            </div>

                            {{-- الملاحظات --}}
                            <div class="col-12">
                                <label for="notes" class="form-label fw-semibold">
                                    ملاحظات
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    rows="4"
                                    maxlength="2000"
                                    class="form-control @error('notes') is-invalid @enderror"
                                >{{ old('notes', $feeSchedule->notes) }}</textarea>

                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <a href="{{ route('registrar.fee-schedules.show', $feeSchedule) }}"
                               class="btn btn-light border">
                                إلغاء
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                حفظ التعديلات
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
