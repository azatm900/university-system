
@extends('layouts.app')

@section('title', 'إنشاء لائحة رسوم')

@section('content')
<div class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:py-8" dir="rtl">

    {{-- رأس الصفحة --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">
                إنشاء لائحة رسوم جديدة
            </h1>
            <p class="mt-2 text-sm text-[var(--text-muted)]">
                إنشاء مسودة رسوم مرتبطة بدفعة دراسية محددة.
            </p>
        </div>

        <a href="{{ route('registrar.fee-schedules.index') }}"
           class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 py-2 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)] focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2">
            <i class="bi bi-arrow-right"></i>
            العودة للوائح الرسوم
        </a>
    </div>

    {{-- رسائل التحقق --}}
    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-200" role="alert">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <i class="bi bi-exclamation-circle"></i>
                يرجى مراجعة البيانات التالية:
            </div>
            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- النموذج --}}
    <div class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--surface)]">

        <div class="border-b border-[var(--border)] px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800 dark:bg-brand-900/40 dark:text-brand-300">
                    <i class="bi bi-file-earmark-plus text-lg"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[var(--text)]">
                        بيانات لائحة الرسوم
                    </h2>
                    <p class="mt-1 text-sm text-[var(--text-muted)]">
                        أدخل البيانات الأساسية لإنشاء اللائحة.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-7">

            {{-- تنبيه --}}
            <div class="mb-7 flex gap-3 rounded-lg border border-sky-200 bg-sky-50 p-4 text-sky-900 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
                <i class="bi bi-info-circle mt-0.5 shrink-0"></i>
                <p class="text-sm leading-6">
                    سيتم إنشاء اللائحة كمسودة، ويمكنك إضافة بنود الرسوم وتعديلها قبل اعتمادها.
                    لا تؤثر المسودة على فواتير الطلاب.
                </p>
            </div>

            <form method="POST" action="{{ route('registrar.fee-schedules.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-x-6 gap-y-6 md:grid-cols-2">

                    {{-- الدفعة --}}
                    <div class="md:col-span-2">
                        <label for="batch_id" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            الدفعة الدراسية
                            <span class="text-red-600">*</span>
                        </label>

                        <select
                            name="batch_id"
                            id="batch_id"
                            required
                            class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('batch_id') border-red-500 @enderror"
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
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror

                        @if($batches->isEmpty())
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                لا توجد دفعات نشطة. أنشئ دفعة دراسية أولاً.
                            </p>
                        @endif

                        <p class="mt-2 text-xs text-[var(--text-muted)]">
                            كل لائحة رسوم ترتبط بدفعة واحدة فقط.
                        </p>
                    </div>

                    {{-- عنوان اللائحة --}}
                    <div class="md:col-span-2">
                        <label for="title" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            عنوان لائحة الرسوم
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            maxlength="150"
                            placeholder="مثال: لائحة الرسوم الدراسية للدفعة 2026"
                            required
                            class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition placeholder:text-[var(--text-muted)] focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('title') border-red-500 @enderror"
                        >

                        @error('title')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- بداية السريان --}}
                    <div>
                        <label for="effective_from" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            تاريخ بداية السريان
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            value="{{ old('effective_from') }}"
                            class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('effective_from') border-red-500 @enderror"
                        >

                        @error('effective_from')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- نهاية السريان --}}
                    <div>
                        <label for="effective_until" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            تاريخ نهاية السريان
                        </label>

                        <input
                            type="date"
                            name="effective_until"
                            id="effective_until"
                            value="{{ old('effective_until') }}"
                            class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('effective_until') border-red-500 @enderror"
                        >

                        @error('effective_until')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- تاريخ الاستحقاق --}}
                    <div>
                        <label for="due_date" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            تاريخ استحقاق الرسوم
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="date"
                            name="due_date"
                            id="due_date"
                            value="{{ old('due_date') }}"
                            class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('due_date') border-red-500 @enderror"
                        >

                        @error('due_date')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-5 text-[var(--text-muted)]">
                            يجب تحديد هذا التاريخ قبل اعتماد اللائحة، وسيُستخدم تلقائياً عند إنشاء فواتير طلاب الدفعة.
                        </p>
                    </div>

                    {{-- الملاحظات --}}
                    <div class="md:col-span-2">
                        <label for="notes" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                            ملاحظات
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="4"
                            maxlength="2000"
                            placeholder="أضف أي ملاحظات أو توضيحات حول هذه اللائحة..."
                            class="block w-full resize-y rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm leading-6 text-[var(--text)] outline-none transition placeholder:text-[var(--text-muted)] focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 @error('notes') border-red-500 @enderror"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- حالة اللائحة --}}
                <div class="mt-8 flex flex-col gap-3 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[var(--text)]">
                            حالة اللائحة عند الإنشاء
                        </p>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            لا يتم اعتماد الرسوم تلقائياً.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300">
                        <i class="bi bi-pencil-square"></i>
                        مسودة
                    </span>
                </div>

                {{-- الأزرار --}}
                <div class="mt-7 flex flex-col-reverse gap-3 border-t border-[var(--border)] pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('registrar.fee-schedules.index') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 py-2.5 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)] focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                    >
                        إلغاء
                    </a>

                    <button
                        type="submit"
                        @disabled($batches->isEmpty())
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-brand-800 bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-brand-900 hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <i class="bi bi-save"></i>
                        إنشاء المسودة
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
