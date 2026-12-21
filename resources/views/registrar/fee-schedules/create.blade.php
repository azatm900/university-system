@extends('layouts.app')

@section('title', 'إنشاء لائحة رسوم')

@section('content')
<style>
    .fee-create-page {
        --fee-accent: #0d9488;
        --fee-accent-dark: #115e59;
        --fee-accent-soft: rgba(13, 148, 136, .09);
        color: var(--text);
    }

    .fee-create-page .fee-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
    }

    .fee-create-page .fee-section {
        padding: 24px;
    }

    .fee-create-page .fee-section + .fee-section {
        border-top: 1px solid var(--border);
    }

    .fee-create-page .fee-section-heading {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 22px;
    }

    .fee-create-page .fee-section-icon {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: var(--fee-accent);
        background: var(--fee-accent-soft);
        font-size: 17px;
    }

    .fee-create-page .fee-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
    }

    .fee-create-page .fee-control {
        display: block;
        width: 100%;
        min-height: 46px;
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 10px 13px;
        background: var(--surface);
        color: var(--text);
        font-size: 13px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .fee-create-page .fee-control:focus {
        border-color: var(--fee-accent);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .12);
    }

    .fee-create-page .fee-control::placeholder {
        color: var(--text-muted);
        opacity: .8;
    }

    .fee-create-page .fee-control option {
        background: var(--surface);
        color: var(--text);
    }

    .fee-create-page .fee-control.is-invalid {
        border-color: #dc2626;
    }

    .fee-create-page .fee-hint {
        display: block;
        margin-top: 7px;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .fee-create-page .fee-error {
        margin-top: 7px;
        color: #dc2626;
        font-size: 12px;
    }

    .fee-create-page .fee-required {
        color: #dc2626;
    }

    .fee-create-page .fee-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 8px 13px;
        background: rgba(245, 158, 11, .10);
        color: #b45309;
        font-size: 12px;
        font-weight: 700;
    }

    .dark .fee-create-page .fee-status {
        border-color: rgba(217, 119, 6, .4);
        color: #fbbf24;
    }

    .fee-create-page .fee-info {
        display: flex;
        gap: 12px;
        border: 1px solid rgba(13, 148, 136, .25);
        border-radius: 10px;
        padding: 15px 17px;
        background: var(--fee-accent-soft);
        color: var(--text);
        font-size: 12px;
        line-height: 1.9;
    }

    .fee-create-page .fee-info-icon {
        flex-shrink: 0;
        color: var(--fee-accent);
        font-size: 17px;
    }

    .fee-create-page .fee-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid var(--border);
        padding: 20px 24px;
    }

    .fee-create-page .fee-button {
        display: inline-flex;
        min-height: 43px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        padding: 10px 19px;
        font-size: 13px;
        font-weight: 700;
        transition: background .18s ease, border-color .18s ease, opacity .18s ease;
    }

    .fee-create-page .fee-button-secondary {
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text);
    }

    .fee-create-page .fee-button-secondary:hover {
        background: var(--surface-2);
    }

    .fee-create-page .fee-button-primary {
        border: 1px solid var(--fee-accent-dark);
        background: var(--fee-accent-dark);
        color: white;
    }

    .fee-create-page .fee-button-primary:hover {
        background: #134e4a;
    }

    .fee-create-page .fee-button-primary:disabled {
        cursor: not-allowed;
        opacity: .5;
    }

    .fee-create-page .fee-validation {
        margin-bottom: 20px;
        border: 1px solid #fca5a5;
        border-radius: 10px;
        padding: 16px 18px;
        background: rgba(239, 68, 68, .07);
        color: #b91c1c;
    }

    .dark .fee-create-page .fee-validation {
        border-color: rgba(185, 28, 28, .55);
        color: #fca5a5;
    }

    @media (max-width: 640px) {
        .fee-create-page .fee-section {
            padding: 18px;
        }

        .fee-create-page .fee-actions {
            padding: 17px 18px;
        }

        .fee-create-page .fee-actions .fee-button {
            width: 100%;
        }
    }
</style>

<div class="fee-create-page mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:py-8" dir="rtl">

    {{-- Page heading --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-[var(--text-muted)]">
                <span>التسجيل</span>
                <i class="bi bi-chevron-left text-[10px]"></i>
                <a href="{{ route('registrar.fee-schedules.index') }}" class="hover:text-brand-700">
                    لوائح الرسوم
                </a>
                <i class="bi bi-chevron-left text-[10px]"></i>
                <span class="text-[var(--text)]">إنشاء لائحة</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">
                إنشاء لائحة رسوم جديدة
            </h1>

            <p class="mt-2 text-sm leading-6 text-[var(--text-muted)]">
                إعداد مسودة لائحة رسوم مرتبطة بدفعة دراسية محددة.
            </p>
        </div>

        <a href="{{ route('registrar.fee-schedules.index') }}"
           class="fee-button fee-button-secondary">
            <i class="bi bi-arrow-right"></i>
            العودة للوائح الرسوم
        </a>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="fee-validation" role="alert">
            <div class="mb-2 flex items-center gap-2 font-bold text-sm">
                <i class="bi bi-exclamation-circle"></i>
                يرجى مراجعة البيانات التالية:
            </div>

            <ul class="list-inside list-disc space-y-1 text-xs leading-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('registrar.fee-schedules.store') }}">
        @csrf

        <div class="fee-panel overflow-hidden">

            {{-- Basic information --}}
            <section class="fee-section">
                <div class="fee-section-heading">
                    <div class="fee-section-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-[var(--text)]">
                            البيانات الأساسية
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-[var(--text-muted)]">
                            حدد الدفعة الدراسية واسم لائحة الرسوم.
                        </p>
                    </div>
                </div>

                <div class="fee-info mb-6">
                    <i class="bi bi-info-circle fee-info-icon mt-0.5"></i>
                    <p>
                        سيتم إنشاء اللائحة كمسودة. يمكنك إضافة بنود الرسوم وتعديلها قبل اعتمادها.
                        لن تؤثر المسودة على فواتير الطلاب.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">

                    {{-- Batch --}}
                    <div class="md:col-span-2">
                        <label for="batch_id" class="fee-label">
                            الدفعة الدراسية
                            <span class="fee-required">*</span>
                        </label>

                        <select
                            name="batch_id"
                            id="batch_id"
                            required
                            class="fee-control @error('batch_id') is-invalid @enderror"
                        >
                            <option value="">اختر الدفعة الدراسية</option>

                            @foreach($batches as $batch)
                                <option
                                    value="{{ $batch->id }}"
                                    @selected(old('batch_id', $selectedBatchId) == $batch->id)
                                >
                                    {{ $batch->program?->name ?? 'برنامج غير محدد' }}
                                    — {{ $batch->name }}
                                    ({{ $batch->code }})
                                    — {{ $batch->admission_year }}
                                </option>
                            @endforeach
                        </select>

                        @error('batch_id')
                            <p class="fee-error">{{ $message }}</p>
                        @enderror

                        @if($batches->isEmpty())
                            <p class="fee-error">
                                لا توجد دفعات نشطة. أنشئ دفعة دراسية أولاً.
                            </p>
                        @endif

                        <span class="fee-hint">
                            كل لائحة رسوم ترتبط بدفعة دراسية واحدة فقط.
                        </span>
                    </div>

                    {{-- Title --}}
                    <div class="md:col-span-2">
                        <label for="title" class="fee-label">
                            عنوان لائحة الرسوم
                            <span class="fee-required">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            maxlength="150"
                            placeholder="مثال: لائحة الرسوم الدراسية للدفعة 2026"
                            required
                            class="fee-control @error('title') is-invalid @enderror"
                        >

                        @error('title')
                            <p class="fee-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Effective dates --}}
            <section class="fee-section">
                <div class="fee-section-heading">
                    <div class="fee-section-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-[var(--text)]">
                            التواريخ وفترة السريان
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-[var(--text-muted)]">
                            حدد الفترة الزمنية وتاريخ استحقاق الرسوم.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">

                    {{-- Effective from --}}
                    <div>
                        <label for="effective_from" class="fee-label">
                            تاريخ بداية السريان
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            value="{{ old('effective_from') }}"
                            class="fee-control @error('effective_from') is-invalid @enderror"
                        >

                        @error('effective_from')
                            <p class="fee-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Effective until --}}
                    <div>
                        <label for="effective_until" class="fee-label">
                            تاريخ نهاية السريان
                        </label>

                        <input
                            type="date"
                            name="effective_until"
                            id="effective_until"
                            value="{{ old('effective_until') }}"
                            class="fee-control @error('effective_until') is-invalid @enderror"
                        >

                        @error('effective_until')
                            <p class="fee-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Due date --}}
                    <div class="md:col-span-2">
                        <label for="due_date" class="fee-label">
                            تاريخ استحقاق الرسوم
                            <span class="fee-required">*</span>
                        </label>

                        <input
                            type="date"
                            name="due_date"
                            id="due_date"
                            value="{{ old('due_date') }}"
                            class="fee-control @error('due_date') is-invalid @enderror"
                        >

                        @error('due_date')
                            <p class="fee-error">{{ $message }}</p>
                        @enderror

                        <span class="fee-hint">
                            يجب تحديد هذا التاريخ قبل اعتماد اللائحة، وسيُستخدم تلقائياً عند إنشاء فواتير طلاب الدفعة.
                        </span>
                    </div>

                </div>
            </section>

            {{-- Notes --}}
            <section class="fee-section">
                <div class="fee-section-heading">
                    <div class="fee-section-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-[var(--text)]">
                            الملاحظات والتوضيحات
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-[var(--text-muted)]">
                            أضف أي معلومات إضافية متعلقة باللائحة.
                        </p>
                    </div>
                </div>

                <div>
                    <label for="notes" class="fee-label">
                        الملاحظات
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="4"
                        maxlength="2000"
                        placeholder="أضف أي ملاحظات أو توضيحات حول هذه اللائحة..."
                        class="fee-control resize-y leading-7 @error('notes') is-invalid @enderror"
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="fee-error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Initial status --}}
            <section class="fee-section">
                <div class="flex flex-col gap-4 rounded-xl border border-[var(--border)] bg-[var(--surface-2)] p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-500/10 text-amber-600">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-[var(--text)]">
                                حالة اللائحة عند الإنشاء
                            </p>
                            <p class="mt-1 text-xs leading-6 text-[var(--text-muted)]">
                                لن يتم اعتماد الرسوم تلقائياً. ستحتاج إلى مراجعة البنود واعتماد اللائحة لاحقاً.
                            </p>
                        </div>
                    </div>

                    <span class="fee-status shrink-0">
                        <i class="bi bi-pencil-square"></i>
                        مسودة
                    </span>
                </div>
            </section>

            {{-- Actions --}}
            <div class="fee-actions">
                <a
                    href="{{ route('registrar.fee-schedules.index') }}"
                    class="fee-button fee-button-secondary"
                >
                    إلغاء
                </a>

                <button
                    type="submit"
                    @disabled($batches->isEmpty())
                    class="fee-button fee-button-primary"
                >
                    <i class="bi bi-save"></i>
                    إنشاء المسودة
                </button>
            </div>

        </div>
    </form>
</div>
@endsection
