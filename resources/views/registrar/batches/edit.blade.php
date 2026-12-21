@extends('layouts.app')

@section('title', __('batches.edit_title'))

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('registrar.batches.index') }}"
                   class="transition hover:text-teal-600">
                    {{ __('batches.title') }}
                </a>
                <span>/</span>
                <a href="{{ route('registrar.batches.show', $batch) }}"
                   class="transition hover:text-teal-600">
                    {{ $batch->name }}
                </a>
                <span>/</span>
                <span class="text-gray-700 dark:text-gray-300">
                    {{ __('batches.edit_title') }}
                </span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('batches.edit_title') }}
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ __('batches.edit_subtitle') }}
            </p>
        </div>

        <a href="{{ route('registrar.batches.show', $batch) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
            <span>{{ __('batches.back_to_details') }}</span>
        </a>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/50 dark:bg-red-950/30">
            <div class="flex items-start gap-3">
                <div class="min-w-0">
                    <h3 class="font-semibold text-red-800 dark:text-red-300">
                        {{ __('batches.validation_errors') }}
                    </h3>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700 dark:text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('registrar.batches.update', $batch) }}"
          method="POST"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Basic information --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

            <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ __('batches.batch_information') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('batches.edit_description') }}
                </p>
            </div>

            <div class="space-y-6 p-6">

                {{-- Program --}}
                <div>
                    <label for="program_id"
                           class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('batches.program') }}
                        <span class="text-red-500">*</span>
                    </label>

                    <select name="program_id"
                            id="program_id"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <option value="">
                            {{ __('batches.select_program') }}
                        </option>

                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}"
                                @selected(old('program_id', $batch->program_id) == $program->id)>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Name and code --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="name"
                               class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('batches.name') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $batch->name) }}"
                               required
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code"
                               class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('batches.code') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="code"
                               id="code"
                               value="{{ old('code', $batch->code) }}"
                               required
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">

                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Date information --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

            <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ __('batches.date_information') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('batches.date_description') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-3">

                <div>
                    <label for="admission_year"
                           class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('batches.admission_year') }}
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="admission_year"
                           id="admission_year"
                           value="{{ old('admission_year', $batch->admission_year) }}"
                           required
                           min="1900"
                           max="2100"
                           class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">

                    @error('admission_year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_date"
                           class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('batches.start_date') }}
                    </label>

                    <input type="date"
                           name="start_date"
                           id="start_date"
                           value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">

                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date"
                           class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('batches.end_date') }}
                    </label>

                    <input type="date"
                           name="end_date"
                           id="end_date"
                           value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white">

                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Notes and status --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

            <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ __('batches.notes_status') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('batches.notes_description') }}
                </p>
            </div>

            <div class="space-y-6 p-6">

                <div>
                    <label for="notes"
                           class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('batches.notes') }}
                    </label>

                    <textarea name="notes"
                              id="notes"
                              rows="4"
                              class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                              placeholder="{{ __('batches.notes_placeholder') }}">{{ old('notes', $batch->notes) }}</textarea>

                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <label for="is_active" class="flex cursor-pointer items-start gap-3">
                        <input type="hidden" name="is_active" value="0">

                        <input type="checkbox"
                               name="is_active"
                               id="is_active"
                               value="1"
                               @checked((bool) old('is_active', $batch->is_active))
                               class="mt-1 h-5 w-5 rounded border-gray-300 text-teal-600 focus:ring-teal-500">

                        <span>
                            <span class="block text-sm font-semibold text-gray-900 dark:text-white">
                                {{ __('batches.activate_batch') }}
                            </span>
                            <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">
                                {{ __('batches.edit_status_description') }}
                            </span>
                        </span>
                    </label>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('registrar.batches.show', $batch) }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                {{ __('batches.cancel') }}
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-teal-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                {{ __('batches.update') }}
            </button>
        </div>

    </form>
</div>
@endsection
