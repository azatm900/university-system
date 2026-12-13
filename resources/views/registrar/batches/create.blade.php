
@extends('layouts.app')

@section('title', 'إضافة دفعة جديدة')

@section('content')
<div class="space-y-6">

    <x-page-header
        title="إضافة دفعة جديدة"
        subtitle="إنشاء دفعة وربطها ببرنامج أكاديمي وتحديد سنة القبول"
    >
        <x-slot:actions>
            <x-button href="{{ route('registrar.batches.index') }}" variant="secondary">
                <x-icon name="arrow-right" class="h-4 w-4" />
                العودة إلى الدفعات
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)]">

        <div class="border-b border-[var(--border)] px-6 py-5">
            <h3 class="font-bold text-[var(--text)]">بيانات الدفعة</h3>
            <p class="mt-1 text-sm text-[var(--text-muted)]">
                أدخل البيانات الأساسية للدفعة الدراسية.
            </p>
        </div>

        <form action="{{ route('registrar.batches.store') }}" method="POST" class="space-y-6 p-6">
            @csrf

            @if($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-700 dark:text-red-400">
                    <p class="mb-2 font-semibold">يرجى مراجعة الأخطاء التالية:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <label for="program_id" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        البرنامج الأكاديمي <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="program_id"
                        name="program_id"
                        required
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >
                        <option value="">اختر البرنامج الأكاديمي</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}"
                                @selected(old('program_id') == $program->id)>
                                {{ $program->name }} ({{ $program->code }})
                            </option>
                        @endforeach
                    </select>

                    @error('program_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        اسم الدفعة <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="100"
                        placeholder="مثال: دفعة طب 2026"
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] placeholder:text-[var(--text-muted)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        رمز الدفعة <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        required
                        maxlength="30"
                        placeholder="مثال: MED-2026"
                        dir="ltr"
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-left text-sm text-[var(--text)] placeholder:text-[var(--text-muted)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >

                    @error('code')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admission_year" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        سنة القبول <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="admission_year"
                        name="admission_year"
                        value="{{ old('admission_year', now()->year) }}"
                        required
                        min="2000"
                        max="2100"
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >

                    @error('admission_year')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_date" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        تاريخ بداية الدفعة
                    </label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >

                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        تاريخ نهاية الدفعة
                    </label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >

                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-[var(--text)]">
                        ملاحظات
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        placeholder="ملاحظات إضافية حول الدفعة..."
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] placeholder:text-[var(--text-muted)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[var(--border)] bg-[var(--surface-2)] p-4 transition hover:bg-[var(--surface)]">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', '1') == '1')
                            class="h-4 w-4 rounded border-[var(--border)] text-primary-600 focus:ring-primary-500"
                        >

                        <span>
                            <span class="block text-sm font-semibold text-[var(--text)]">
                                تفعيل الدفعة
                            </span>
                            <span class="mt-1 block text-xs text-[var(--text-muted)]">
                                ستظهر الدفعة ضمن الخيارات المتاحة عند تسجيل الطلاب.
                            </span>
                        </span>
                    </label>
                </div>

            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[var(--border)] pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('registrar.batches.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-[var(--border)] bg-[var(--surface)] px-6 py-3 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)]">
                    إلغاء
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-700">
                    <x-icon name="save" class="h-4 w-4" />
                    حفظ الدفعة
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
