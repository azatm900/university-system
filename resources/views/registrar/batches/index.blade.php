@extends('layouts.app')

@section('title', __('batches.title'))

@section('content')
@php
    $totalBatches = $batches->total();
    $activeBatches = $batches->getCollection()->where('is_active', true)->count();
    $inactiveBatches = $batches->getCollection()->where('is_active', false)->count();
    $totalStudents = $batches->getCollection()->sum('students_count');
@endphp

<div class="batches-page space-y-6">

    {{-- Page header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-[var(--text-muted)]">
                <span>{{ __('navigation.registrar') }}</span>
                <span>/</span>
                <span>{{ __('batches.title') }}</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">
                {{ __('batches.title') }}
            </h1>

            <p class="mt-1 text-sm text-[var(--text-muted)]">
                {{ __('batches.subtitle') }}
            </p>
        </div>

        <a href="{{ route('registrar.batches.create') }}"
           class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
            <span class="text-lg leading-none">+</span>
            <span>{{ __('batches.add') }}</span>
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('batches.total_batches') }}
                </span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-lg text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">▤</span>
            </div>

            <div class="mt-4">
                <p class="text-3xl font-bold tabular-nums text-[var(--text)]">
                    {{ number_format($totalBatches) }}
                </p>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.all_batches') }}
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('batches.active_batches') }}
                </span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-lg text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">✓</span>
            </div>

            <div class="mt-4">
                <p class="text-3xl font-bold tabular-nums text-[var(--text)]">
                    {{ number_format($activeBatches) }}
                </p>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.within_results') }}
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('batches.inactive_batches') }}
                </span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">Ⅱ</span>
            </div>

            <div class="mt-4">
                <p class="text-3xl font-bold tabular-nums text-[var(--text)]">
                    {{ number_format($inactiveBatches) }}
                </p>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.within_results') }}
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('batches.students') }}
                </span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-lg text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">♙</span>
            </div>

            <div class="mt-4">
                <p class="text-3xl font-bold tabular-nums text-[var(--text)]">
                    {{ number_format($totalStudents) }}
                </p>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.within_batches') }}
                </p>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <section class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)]">
        <div class="border-b border-[var(--border)] px-5 py-4">
            <h2 class="font-semibold text-[var(--text)]">
                {{ __('batches.filters_title') }}
            </h2>

            <p class="mt-1 text-sm text-[var(--text-muted)]">
                {{ __('batches.filters_subtitle') }}
            </p>
        </div>

        <form method="GET"
              action="{{ route('registrar.batches.index') }}"
              class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2 xl:grid-cols-4">

            <div class="xl:col-span-2">
                <label for="batch-search"
                       class="mb-2 block text-sm font-medium text-[var(--text)]">
                    {{ __('common.search') }}
                </label>

                <input
                    id="batch-search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('batches.search_placeholder') }}"
                    class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] placeholder:text-[var(--text-muted)] focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                >
            </div>

            <div>
                <label for="program-filter"
                       class="mb-2 block text-sm font-medium text-[var(--text)]">
                    {{ __('batches.program') }}
                </label>

                <select
                    id="program-filter"
                    name="program_id"
                    class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                >
                    <option value="">{{ __('batches.all_programs') }}</option>

                    @foreach($programs as $program)
                        <option value="{{ $program->id }}"
                            @selected((string) request('program_id') === (string) $program->id)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
            </div

>

            <div>
                <label for="status-filter"
                       class="mb-2 block text-sm font-medium text-[var(--text)]">
                    {{ __('batches.status') }}
                </label>

                <select
                    id="status-filter"
                    name="status"
                    class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-3 text-sm text-[var(--text)] focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                >
                    <option value="">{{ __('batches.all_statuses') }}</option>

                    <option value="active" @selected(request('status') === 'active')>
                        {{ __('batches.active') }}
                    </option>

                    <option value="inactive" @selected(request('status') === 'inactive')>
                        {{ __('batches.inactive') }}
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2 md:col-span-2 xl:col-span-4">
                <button type="submit"
                        class="inline-flex min-h-10 items-center justify-center rounded-xl bg-teal-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-teal-800">
                    {{ __('batches.apply_search') }}
                </button>

                <a href="{{ route('registrar.batches.index') }}"
                   class="inline-flex min-h-10 items-center justify-center rounded-xl border border-[var(--border)] px-5 py-2 text-sm font-medium text-[var(--text)] transition hover:bg-[var(--surface-2)]">
                    {{ __('batches.reset') }}
                </a>
            </div>
        </form>
    </section>

    {{-- Batches table --}}
    <section class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)]">

        <div class="flex flex-col gap-2 border-b border-[var(--border)] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-[var(--text)]">
                    {{ __('batches.list_title') }}
                </h2>

                <p class="mt-1 text-sm text-[var(--text-muted)]">
                    {{ __('batches.list_subtitle') }}
                </p>
            </div>

            <span class="text-sm text-[var(--text-muted)]">
                {{ __('batches.total_results') }}:
                <strong class="font-semibold text-[var(--text)]">
                    {{ number_format($batches->total()) }}
                </strong>
            </span>
        </div>

        @if($batches->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-start text-sm">
                    <thead class="bg-[var(--surface-2)] text-xs font-semibold text-[var(--text-muted)]">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('batches.id') }}</th>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('batches.batch') }}</th>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('batches.program') }}</th>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('batches.admission_year') }}</th>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('batches.students_count') }}</th>
                            <th class="whitespace-nowrap px-5 py-4">{{ __('common.status') }}</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center">{{ __('batches.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[var(--border)]">
                        @foreach($batches as $batch)
                            <tr class="transition hover:bg-[var(--surface-2)]">

                                <td class="whitespace-nowrap px-5 py-4 text-[var(--text-muted)]">
                                    #{{ $batch->id }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-[var(--text)]">
                                        {{ $batch->name }}
                                    </div>

                                    <div class="mt-1 text-xs text-[var(--text-muted)]">
                                        {{ __('batches.code') }}: {{ $batch->code }}
                                    </div>

                                    @if($batch->start_date || $batch->end_date)
                                        <div class="mt-1 text-xs text-[var(--text-muted)]">
                                            @if($batch->start_date)
                                                {{ __('batches.from') }}
                                                {{ \Illuminate\Support\Carbon::parse($batch->start_date)->format('Y-m-d') }}
                                            @endif

                                            @if($batch->end_date)
                                                {{ __('batches.to') }}
                                                {{ \Illuminate\Support\Carbon::parse($batch->end_date)->format('Y-m-d') }}
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-medium text-[var(--text)]">
                                        {{ $batch->program?->name ?? '—' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium tabular-nums text-[var(--text)]">
                                    {{ $batch->admission_year }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-[var(--surface-2)] px-2.5 py-1 font-semibold tabular-nums text-[var(--text)]">
                                        {{ number_format($batch->students_count) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($batch->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {{ __('batches.active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            {{ __('batches.inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('registrar.batches.show', $batch) }}"
                                           class="inline-flex h-9 items-center justify-center rounded-lg border border-[var(--border)] px-3 text-xs font-medium text-[var(--text)] transition hover:bg-[var(--surface-2)]"
                                           title="{{ __('batches.view_details') }}">
                                            {{ __('batches.view') }}
                                        </a>

                                        <a href="{{ route('registrar.batches.edit', $batch) }}"
                                           class="inline-flex h-9 items-center justify-center rounded-lg border border-[var(--border)] px-3 text-xs font-medium text-[var(--text)] transition hover:bg-[var(--surface-2)]"
                                           title="{{ __('batches.edit_batch') }}">
                                            {{ __('batches.edit') }}
                                        </a>

                                        <form method="POST"
                                              action="{{ route('registrar.batches.toggle-status', $batch) }}"
                                              onsubmit="return confirm(@js($batch->is_active ? __('batches.confirm_deactivate') : __('batches.confirm_activate')))">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="inline-flex h-9 items-center justify-center rounded-lg px-3 text-xs font-semibold transition
                                                    {{ $batch->is_active
                                                        ? 'bg-amber-50 text-amber-700 hover:bg-amber-100 dark:bg-amber-900/30 dark:text-amber-300'
                                                        : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300' }}">
                                                {{ $batch->is_active ? __('batches.deactivate') : __('batches.activate') }}
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[var(--border)] px-5 py-4">
                {{ $batches->links() }}
            </div>
        @else
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--surface-2)] text-2xl text-[var(--text-muted)]">
                    ▤
                </div>

                <h3 class="mt-4 text-base font-semibold text-[var(--text)]">
                    {{ __('batches.no_batches') }}
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[var(--text-muted)]">
                    {{ __('batches.no_batches_description') }}
                </p>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                    <a href="{{ route('registrar.batches.index') }}"
                       class="inline-flex min-h-10 items-center justify-center rounded-xl border border-[var(--border)] px-4 py-2 text-sm font-medium text-[var(--text)] transition hover:bg-[var(--surface-2)]">
                        {{ __('batches.clear_filters') }}
                    </a>

                    <a href="{{ route('registrar.batches.create') }}"
                       class="inline-flex min-h-10 items-center justify-center rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-800">
                        {{ __('batches.add') }}
                    </a>
                </div>
            </div>
        @endif

    </section>

</div>
@endsection