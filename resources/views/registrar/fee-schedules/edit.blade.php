@extends('layouts.app')

@section('title', 'تعديل لائحة الرسوم')

@section('content')
<style>
    .fee-edit-page {
        --fee-brand: #0d9488;
        --fee-brand-dark: #115e59;
        --fee-soft: rgba(13,148,136,.09);
        color: var(--text);
    }

    .fee-edit-page .fee-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
    }

    .fee-edit-page .fee-panel-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 21px;
        border-bottom: 1px solid var(--border);
    }

    .fee-edit-page .fee-panel-body {
        padding: 23px;
    }

    .fee-edit-page .fee-icon {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--fee-soft);
        color: var(--fee-brand);
        font-size: 18px;
    }

    .fee-edit-page .fee-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
    }

    .fee-edit-page .fee-required {
        color: #dc2626;
    }

    .fee-edit-page .fee-control {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--surface);
        color: var(--text);
        font-size: 13px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .fee-edit-page textarea.fee-control {
        min-height: 115px;
        resize: vertical;
        line-height: 1.8;
    }

    .fee-edit-page .fee-control:focus {
        border-color: var(--fee-brand);
        box-shadow: 0 0 0 3px rgba(13,148,136,.12);
    }

    .fee-edit-page .fee-control::placeholder {
        color: var(--text-muted);
    }

    .fee-edit-page .fee-control.is-invalid {
        border-color: #dc2626;
    }

    .fee-edit-page .fee-control option {
        background: var(--surface);
        color: var(--text);
    }

    .fee-edit-page .fee-error {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 11px;
    }

    .fee-edit-page .fee-hint {
        display: block;
        margin-top: 7px;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .fee-edit-page .fee-readonly {
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-2);
    }

    .fee-edit-page .fee-readonly-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .fee-edit-page .fee-readonly-value {
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .fee-edit-page .fee-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        border: 1px solid rgba(217,119,6,.3);
        border-right: 4px solid #d97706;
        border-radius: 10px;
        background: rgba(245,158,11,.07);
    }

    .fee-edit-page .fee-notice-icon {
        color: #d97706;
        font-size: 19px;
        flex-shrink: 0;
    }

    .fee-edit-page .fee-button {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        transition: background .18s ease, border-color .18s ease;
    }

    .fee-edit-page .fee-button-primary {
        background: var(--fee-brand-dark);
        border-color: var(--fee-brand-dark);
        color: #fff;
    }

    .fee-edit-page .fee-button-primary:hover {
        background: #134e4a;
        color: #fff;
    }

    .fee-edit-page .fee-button-secondary {
        background: var(--surface);
        border-color: var(--border);
        color: var(--text);
    }

    .fee-edit-page .fee-button-secondary:hover {
        background: var(--surface-2);
    }

    .fee-edit-page .fee-button:focus-visible,
    .fee-edit-page a:focus-visible {
        outline: 2px solid var(--fee-brand);
        outline-offset: 3px;
    }

    .fee-edit-page .fee-alert {
        padding: 14px 17px;
        border: 1px solid rgba(220,38,38,.3);
        border-radius: 9px;
        background: rgba(239,68,68,.07);
        color: #dc2626;
        font-size: 12px;
        line-height: 1.9;
    }

    .fee-edit-page .fee-divider {
        height: 1px;
        background: var(--border);
        margin: 23px 0;
    }

    @media(max-width: 575px) {
        .fee-edit-page .fee-panel-body {
            padding: 17px;
        }

        .fee-edit-page .fee-panel-header {
            padding: 16px 17px;
        }

        .fee-edit-page .fee-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .fee-edit-page .fee-actions .fee-button {
            width: 100%;
        }
    }
</style>

<div class="fee-edit-page mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:py-8"
     dir="rtl">

    {{-- Page header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs text-[var(--text-muted)]">
                <a href="{{ route('registrar.fee-schedules.index') }}"
                   class="hover:text-teal-700">
                    لوائح الرسوم
                </a>
                <i class="bi bi-chevron-left text-[10px]"></i>
                <a href="{{ route('registrar.fee-schedules.show', $feeSchedule) }}"
                   class="hover:text-teal-700">
                    تفاصيل اللائحة
                </a>
                <i class="bi bi-chevron-left text-[10px]"></i>
                <span class="text-[var(--text)]">تعديل</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">
                تعديل لائحة الرسوم
            </h1>

            <p class="mt-2 text-sm text-[var(--text-muted)]">
                تعديل بيانات مسودة اللائحة رقم {{ $feeSchedule->version }}.
            </p>
        </div>

        <a href="{{ route('registrar.fee-schedules.show', $feeSchedule) }}"
           class="fee-button fee-button-secondary">
            <i class="bi bi-arrow-right"></i>
            العودة إلى تفاصيل اللائحة
        </a>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="fee-alert mb-5" role="alert">
            <div class="flex items-center gap-2 font-bold">
                <i class="bi bi-exclamation-circle"></i>
                يرجى مراجعة البيانات التالية:
            </div>

            <ul class="mb-0 mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Draft notice --}}
    <div class="fee-notice mb-5">
        <i class="bi bi-info-circle fee-notice-icon"></i>

        <div>
            <h2 class="text-sm font-bold text-[var(--text)]">
                تعديل مسودة اللائحة
            </h2>

            <p class="mt-1 text-xs leading-7 text-[var(--text-muted)]">
                يمكنك تعديل بيانات هذه اللائحة لأنها ما زالت مسودة.
                لن تؤثر هذه التعديلات على الفواتير السابقة.
            </p>
        </div>
    </div>

    {{-- Main form --}}
    <section class="fee-panel">

        <div class="fee-panel-header">
            <div class="fee-icon">
                <i class="bi bi-receipt"></i>
            </div>

            <div>
                <h2 class="text-sm font-bold text-[var(--text)]">
                    بيانات اللائحة
                </h2>

                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    حدّث المعلومات الأساسية وفترة سريان الرسوم.
                </p>
            </div>
        </div>

        <div class="fee-panel-body">

            {{-- Batch information --}}
            <div class="mb-6">
                <h3 class="mb-3 text-xs font-bold text-[var(--text)]">
                    البرنامج والدفعة المرتبطان
                </h3>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <div class="fee-readonly">
                        <span class="fee-readonly-label">البرنامج الأكاديمي</span>

                        <div class="fee-readonly-value">
                            {{ $feeSchedule->batch?->program?->name ?? '—' }}
                        </div>
                    </div>

                    <div class="fee-readonly">
                        <span class="fee-readonly-label">الدفعة الدراسية</span>

                        <div class="fee-readonly-value">
                            {{ $feeSchedule->batch?->name ?? '—' }}
                            — {{ $feeSchedule->batch?->admission_year ?? '—' }}
                        </div>
                    </div>

                </div>

                <p class="fee-hint">
                    لا يمكن تغيير الدفعة المرتبطة بهذه اللائحة.
                </p>
            </div>

            <div class="fee-divider"></div>

            <form method="POST"
                  action="{{ route('registrar.fee-schedules.update', $feeSchedule) }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <h3 class="mb-4 text-xs font-bold text-[var(--text)]">
                        المعلومات الأساسية
                    </h3>

                    <div>
                        <label for="title" class="fee-label">
                            عنوان لائحة الرسوم
                            <span class="fee-required">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $feeSchedule->title) }}"
                            class="fee-control @error('title') is-invalid @enderror"
                            maxlength="150"
                            required
                            placeholder="أدخل عنوان اللائحة"
                        >

                        @error('title')
                            <span class="fee-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="fee-divider"></div>

                <div class="mb-6">
                    <h3 class="mb-4 text-xs font-bold text-[var(--text)]">
                        فترة السريان والاستحقاق
                    </h3>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="effective_from" class="fee-label">
                                تاريخ بداية السريان
                            </label>

                            <input
                                type="date"
                                name="effective_from"
                                id="effective_from"
                                value="{{ old('effective_from', $feeSchedule->effective_from?->format('Y-m-d')) }}"
                                class="fee-control @error('effective_from') is-invalid @enderror"
                            >

                            @error('effective_from')
                                <span class="fee-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="effective_until" class="fee-label">
                                تاريخ نهاية السريان
                            </label>

                            <input
                                type="date"
                                name="effective_until"
                                id="effective_until"
                                value="{{ old('effective_until', $feeSchedule->effective_until?->format('Y-m-d')) }}"
                                class="fee-control @error('effective_until') is-invalid @enderror"
                            >

                            @error('effective_until')
                                <span class="fee-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="due_date" class="fee-label">
                                تاريخ استحقاق الرسوم
                                <span class="fee-required">*</span>
                            </label>

                            <input
                                type="date"
                                name="due_date"
                                id="due_date"
                                value="{{ old('due_date', $feeSchedule->due_date?->format('Y-m-d')) }}"
                                class="fee-control @error('due_date') is-invalid @enderror"
                            >

                            @error('due_date')
                                <span class="fee-error">{{ $message }}</span>
                            @enderror

                            <span class="fee-hint">
                                يجب تحديد تاريخ الاستحقاق قبل اعتماد اللائحة.
                                وسيُستخدم عند إنشاء فواتير طلاب هذه الدفعة.
                            </span>
                        </div>

                    </div>
                </div>

                <div class="fee-divider"></div>

                <div class="mb-6">
                    <h3 class="mb-4 text-xs font-bold text-[var(--text)]">
                        ملاحظات إضافية
                    </h3>

                    <label for="notes" class="fee-label">
                        ملاحظات
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="4"
                        maxlength="2000"
                        class="fee-control @error('notes') is-invalid @enderror"
                        placeholder="أدخل أي ملاحظات متعلقة بلائحة الرسوم..."
                    >{{ old('notes', $feeSchedule->notes) }}</textarea>

                    @error('notes')
                        <span class="fee-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="fee-divider"></div>

                {{-- Actions --}}
                <div class="fee-actions flex flex-wrap items-center justify-between gap-3">

                    <a href="{{ route('registrar.fee-schedules.show', $feeSchedule) }}"
                       class="fee-button fee-button-secondary">
                        <i class="bi bi-x-lg"></i>
                        إلغاء
                    </a>

                    <button type="submit" class="fee-button fee-button-primary">
                        <i class="bi bi-save"></i>
                        حفظ التعديلات
                    </button>

                </div>

            </form>
        </div>
    </section>

</div>
@endsection
