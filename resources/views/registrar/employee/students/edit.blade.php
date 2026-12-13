@extends('layouts.app')

@section('title', __('students.edit.page_title'))

@section('content')
@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $dateFormat = $isArabic ? 'Y/m/d' : 'd M Y';
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('registrar.employee.students.show', $student) }}"
               class="inline-flex items-center gap-2 text-sm font-bold text-slate-800 transition hover:text-green-700 dark:text-slate-200 dark:hover:text-green-400">
                <span>{{ $isArabic ? '→' : '←' }}</span>
                {{ __('students.edit.back') }}
            </a>

            <h1 class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">
                {{ __('students.edit.page_title') }}
            </h1>

            <p class="mt-1 text-sm font-medium text-slate-800 dark:text-slate-200">
                {{ __('students.edit.page_description') }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                {{ __('students.fields.student_number') }}
            </p>
            <p class="mt-1 font-bold text-slate-900 dark:text-white" dir="ltr">
                {{ $student->student_number }}
            </p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/50 dark:bg-red-950/30">
            <div class="flex items-center gap-2 font-bold text-red-800 dark:text-red-400">
                <span>!</span>
                {{ __('students.edit.validation_title') }}
            </div>

            <ul class="mt-3 list-inside list-disc space-y-1 text-sm font-medium text-red-700 dark:text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('registrar.employee.students.update', $student) }}"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Personal Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        <i class="bi bi-person text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 dark:text-white">
                            {{ __('students.edit.personal') }}
                        </h2>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {{ __('students.edit.personal_description') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.name') }}
                        <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="full_name"
                           value="{{ old('full_name', $student->full_name) }}"
                           required
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition placeholder:text-slate-500 focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                    @error('full_name')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.email') }}
                        <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email"
                           value="{{ old('email', $student->email) }}"
                           required dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                    @error('email')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.national_id') }}
                    </label>
                    <input type="text" name="national_id"
                           value="{{ old('national_id', $student->national_id) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.date_of_birth') }}
                    </label>
                    <input type="date" name="date_of_birth"
                           value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.gender') }}
                    </label>
                    <select name="gender"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                        <option value="">{{ __('students.edit.choose_gender') }}</option>
                        <option value="male" @selected(old('gender', $student->gender?->value) === 'male')>
                            {{ __('students.edit.male') }}
                        </option>
                        <option value="female" @selected(old('gender', $student->gender?->value) === 'female')>
                            {{ __('students.edit.female') }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.phone') }}
                    </label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $student->phone) }}"
                           dir="ltr"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.fields.address') }}
                    </label>
                    <textarea name="address" rows="3"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">{{ old('address', $student->address) }}</textarea>
                </div>
            </div>
        </section>

        {{-- Family Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        <i class="bi bi-people text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 dark:text-white">
                            {{ __('students.edit.family') }}
                        </h2>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {{ __('students.edit.family_description') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

                @foreach([
                    'next_of_kin_name' => 'next_of_kin_name',
                    'next_of_kin_phone' => 'next_of_kin_phone',
                    'mother_name' => 'mother_name',
                    'mother_phone' => 'mother_phone',
                    'occupation' => 'occupation',
                ] as $field => $translation)
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                            {{ __("students.edit.fields.$translation") }}
                        </label>
                        <input type="text" name="{{ $field }}"
                               value="{{ old($field, $student->{$field}) }}"
                               @if(str_contains($field, 'phone')) dir="ltr" @endif
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                    </div>
                @endforeach

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.edit.fields.appointment_date') }}
                    </label>
                    <input type="date" name="appointment_date"
                           value="{{ old('appointment_date', $student->appointment_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>
            </div>
        </section>

        {{-- Address Details --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        <i class="bi bi-geo-alt text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 dark:text-white">
                            {{ __('students.edit.address_details') }}
                        </h2>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {{ __('students.edit.address_description') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-3 sm:p-6">
                @foreach(['state', 'district', 'block'] as $field)
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                            {{ __("students.edit.fields.$field") }}
                        </label>
                        <input type="text" name="{{ $field }}"
                               value="{{ old($field, $student->{$field}) }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Additional Academic Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        <i class="bi bi-mortarboard text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 dark:text-white">
                            {{ __('students.edit.academic_extra') }}
                        </h2>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {{ __('students.edit.academic_extra_description') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3 sm:p-6">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.edit.fields.certificate_type') }}
                    </label>
                    <input type="text" name="certificate_type"
                           value="{{ old('certificate_type', $student->certificate_type) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.edit.fields.certificate_date') }}
                    </label>
                    <input type="date" name="certificate_date"
                           value="{{ old('certificate_date', $student->certificate_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.edit.fields.certificate_score') }}
                    </label>
                    <input type="number" name="certificate_score" step="0.01" min="0"
                           value="{{ old('certificate_score', $student->certificate_score) }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-2 block text-sm font-bold text-slate-900 dark:text-slate-100">
                        {{ __('students.edit.fields.academic_notes') }}
                    </label>
                    <textarea name="academic_notes" rows="4"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">{{ old('academic_notes', $student->academic_notes) }}</textarea>
                </div>
            </div>
        </section>

        {{-- Read Only Information --}}
        <section class="overflow-hidden rounded-2xl border border-amber-200 bg-amber-50/70 shadow-sm dark:border-amber-900/50 dark:bg-amber-950/20">
            <div class="border-b border-amber-200 px-5 py-4 dark:border-amber-900/50 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                        <i class="bi bi-lock text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 dark:text-white">
                            {{ __('students.edit.readonly_title') }}
                        </h2>
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                            {{ __('students.edit.readonly_description') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-800 dark:text-slate-200">
                        {{ __('students.fields.student_number') }}
                    </label>
                    <input type="text" value="{{ $student->student_number }}" disabled dir="ltr"
                           class="w-full rounded-xl border border-amber-200 bg-white/70 px-4 py-3 text-sm font-semibold text-slate-800 dark:border-amber-900/50 dark:bg-slate-900/50 dark:text-slate-200">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-800 dark:text-slate-200">
                        {{ __('students.fields.program') }}
                    </label>
                    <input type="text"
                           value="{{ $student->program?->name ?? __('students.show.program_not_specified') }}"
                           disabled
                           class="w-full rounded-xl border border-amber-200 bg-white/70 px-4 py-3 text-sm font-semibold text-slate-800 dark:border-amber-900/50 dark:bg-slate-900/50 dark:text-slate-200">
                </div>
            </div>

            <div class="px-5 pb-5 sm:px-6">
                <p class="text-sm font-semibold leading-6 text-amber-900 dark:text-amber-300">
                    {{ __('students.edit.readonly_notice') }}
                </p>
            </div>
        </section>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('registrar.employee.students.show', $student) }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-900 transition hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700">
                {{ __('students.edit.cancel') }}
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                <i class="bi bi-save"></i>
                {{ __('students.edit.save') }}
            </button>
        </div>

    </form>
</div>
@endsection
