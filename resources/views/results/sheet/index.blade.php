
@extends('layouts.app')

@section('title', __('results_ui.sheet_title'))

@section('content')
<div class="mx-auto w-full space-y-6" dir="rtl">

    <x-page-header
        :title="__('results_ui.sheet_title')"
        :subtitle="__('results_ui.sheet_subtitle')"
    >
        <x-slot:actions>
            <x-button href="{{ route('results.results.index') }}" variant="secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                {{ __('results_ui.back') }}
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-200" role="alert">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <x-icon name="alert-circle" class="h-5 w-5" />
                {{ __('validation.errors') }}
            </div>

            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--surface)]">

        <div class="border-b border-[var(--border)] px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">
                    <x-icon name="file-spreadsheet" class="h-5 w-5" />
                </div>

                <div>
                    <h2 class="text-base font-bold text-[var(--text)]">
                        {{ __('results_ui.sheet_title') }}
                    </h2>
                    <p class="mt-1 text-sm text-[var(--text-muted)]">
                        {{ __('results_ui.sheet_subtitle') }}
                    </p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('results.sheet.show') }}" class="p-5 sm:p-7">

            <div class="mb-6">
                <h3 class="text-sm font-bold text-[var(--text)]">
                    معايير البحث
                </h3>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    حدد البرنامج والدفعة والمستوى والفصل الدراسي لعرض كشف النتائج.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2 xl:grid-cols-3">

                {{-- البرنامج --}}
                <div class="space-y-2">
                    <label for="program_id" class="block text-sm font-semibold text-[var(--text)]">
                        {{ __('results_ui.sheet_program') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="program_id"
                        name="program_id"
                        required
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option value="">{{ __('results_ui.sheet_select_program') }}</option>

                        @foreach($programs as $p)
                            <option
                                value="{{ $p->id }}"
                                @selected((string) request('program_id') === (string) $p->id)
                            >
                                {{ $p->code }} — {{ $p->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_id')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- الدفعة --}}
                <div class="space-y-2">
                    <label for="batch_id" class="block text-sm font-semibold text-[var(--text)]">
                        الدفعة
                    </label>

                    <select
                        id="batch_id"
                        name="batch_id"
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option value="">جميع الدفعات</option>

                        @foreach($batches as $b)
                            @if((string) request('program_id') === (string) $b->program_id)
                                <option
                                    value="{{ $b->id }}"
                                    @selected((string) request('batch_id') === (string) $b->id)
                                >
                                    {{ $b->name }}
                                    @if($b->code)
                                        — {{ $b->code }}
                                    @endif
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @error('batch_id')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- المستوى --}}
                <div class="space-y-2">
                    <label for="level" class="block text-sm font-semibold text-[var(--text)]">
                        {{ __('results_ui.sheet_level') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="level"
                        name="level"
                        required
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option value="">—</option>

                        @foreach($levels as $l)
                            <option
                                value="{{ $l }}"
                                @selected((string) request('level') === (string) $l)
                            >
                                {{ __('results_ui.sheet_level_label') }} {{ $l }}
                            </option>
                        @endforeach
                    </select>

                    @error('level')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- الفصل الدراسي الفعلي --}}
                <div class="space-y-2">
                    <label for="semester_id" class="block text-sm font-semibold text-[var(--text)]">
                        {{ __('results_ui.sheet_semester') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="semester_id"
                        name="semester_id"
                        required
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option value="">{{ __('results_ui.sheet_select_semester') }}</option>

                        @foreach($semesters as $s)
                            <option
                                value="{{ $s->id }}"
                                @selected((string) request('semester_id') === (string) $s->id)
                            >
                                {{ $s->code }} — {{ $s->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('semester_id')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- المقرر --}}
                <div class="space-y-2">
                    <label for="course_id" class="block text-sm font-semibold text-[var(--text)]">
                        {{ __('results_ui.sheet_course') }}
                        <span class="font-normal text-[var(--text-muted)]">
                            ({{ __('results_ui.sheet_optional') }})
                        </span>
                    </label>

                    <select
                        id="course_id"
                        name="course_id"
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option value="">{{ __('results_ui.sheet_all_courses') }}</option>

                        @if(request('program_id'))
                            @php
                                $courses = \App\Models\Course::where('program_id', request('program_id'))
                                    ->when(
                                        request('level'),
                                        fn ($q) => $q->where('level', request('level'))
                                    )
                                    ->orderBy('code')
                                    ->get(['id', 'code', 'name']);
                            @endphp

                            @foreach($courses as $c)
                                <option
                                    value="{{ $c->id }}"
                                    @selected((string) request('course_id') === (string) $c->id)
                                >
                                    {{ $c->code }} — {{ $c->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>

                    @error('course_id')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- حالة المقررات --}}
                <div class="space-y-2">
                    <label for="course_status" class="block text-sm font-semibold text-[var(--text)]">
                        حالة المقررات
                    </label>

                    <select
                        id="course_status"
                        name="course_status"
                        class="block w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-sm text-[var(--text)] outline-none transition focus:border-primary-600 focus:ring-2 focus:ring-primary-600/15"
                    >
                        <option
                            value="all"
                            @selected(request('course_status', 'all') === 'all')
                        >
                            جميع المقررات
                        </option>

                        <option
                            value="active"
                            @selected(request('course_status') === 'active')
                        >
                            المقررات النشطة فقط
                        </option>
                    </select>

                    @error('course_status')
                        <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8 flex flex-col gap-4 border-t border-[var(--border)] pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-[var(--text-muted)]">
                    <span class="text-red-600">*</span>
                    {{ __('validation.required') }}
                </p>

                <div class="flex flex-col gap-2 sm:flex-row">

                    <a
                        href="{{ route('results.sheet.index') }}"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 py-2.5 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)] focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                    >
                        <x-icon name="rotate-ccw" class="h-4 w-4" />
                        {{ __('common.reset') }}
                    </a>

                    <button
                        type="submit"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-primary-700 bg-primary-700 px-6 py-2.5 text-sm font-semibold text-white transition hover:border-primary-800 hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2"
                    >
                        <x-icon name="file-search" class="h-4 w-4" />
                        {{ __('results_ui.sheet_show') }}
                    </button>

                </div>
            </div>

        </form>
    </section>
</div>
@endsection
