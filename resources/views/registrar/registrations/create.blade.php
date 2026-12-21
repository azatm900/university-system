@extends('layouts.app')

@section('title', __('registrations.actions.create'))

@section('content')
<div class="registration-create-page space-y-6">

    <style>
        .registration-create-page {
            color: var(--text);
        }

        .registration-create-page .rc-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .registration-create-page .rc-field {
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-2);
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .registration-create-page .rc-field:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgb(13 148 136 / 12%);
        }

        .registration-create-page .rc-label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            color: var(--text);
            margin-bottom: 8px;
        }

        .registration-create-page .rc-required {
            color: #dc2626;
            margin-inline-start: 3px;
        }

        .registration-create-page .rc-muted {
            color: var(--text-muted);
        }

        .registration-create-page .rc-section {
            padding: 22px;
        }

        .registration-create-page .rc-section + .rc-section {
            border-top: 1px solid var(--border);
        }

        .registration-create-page .rc-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgb(13 148 136 / 10%);
            color: #0d9488;
        }

        .registration-create-page .rc-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .registration-create-page .rc-footer {
            border-top: 1px solid var(--border);
            background: var(--surface-2);
            padding: 18px 22px;
        }

        @media (max-width: 640px) {
            .registration-create-page .rc-section {
                padding: 17px;
            }

            .registration-create-page .rc-footer {
                padding: 16px;
            }
        }
    </style>

    {{-- Page Header --}}
    <x-page-header
        :title="__('registrations.actions.create')"
        :subtitle="__('registrations.subtitle')"
    >
        <x-button
            variant="secondary"
            :href="route('registrar.registrations.index')"
        >
            <x-icon name="arrow-left" :size="16" />
            {{ __('registrations.actions.cancel') }}
        </x-button>
    </x-page-header>

    <form method="POST" action="{{ route('registrar.registrations.store') }}">
        @csrf

        <div class="rc-panel overflow-hidden">

            {{-- Academic Information --}}
            <section class="rc-section">

                <div class="flex items-center gap-3 mb-6">
                    <div class="rc-section-icon">
                        <x-icon name="graduation-cap" :size="19" />
                    </div>

                    <div>
                        <h3 class="font-bold text-base">
                            البيانات الأكاديمية
                        </h3>
                        <p class="text-xs rc-muted mt-1">
                            تحديد الطالب والمقرر المرتبط بالتسجيل
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Student --}}
                    <div>
                        <label class="rc-label" for="student_id">
                            {{ __('registrations.fields.student') }}
                            <span class="rc-required">*</span>
                        </label>

                        <select
                            id="student_id"
                            name="student_id"
                            class="rc-field"
                            required
                        >
                            <option value="">
                                — {{ __('common.select') ?? 'Select' }} —
                            </option>

                            @foreach($students as $st)
                                <option
                                    value="{{ $st->id }}"
                                    @selected(old('student_id') == $st->id)
                                >
                                    {{ $st->full_name ?? $st->user?->name ?? ('#' . $st->id) }}
                                    — {{ $st->student_number ?? '-' }}
                                    — {{ $st->program?->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <p class="rc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Course --}}
                    <div>
                        <label class="rc-label" for="course_id">
                            {{ __('registrations.fields.course') }}
                            <span class="rc-required">*</span>
                        </label>

                        <select
                            id="course_id"
                            name="course_id"
                            class="rc-field"
                            required
                        >
                            <option value="">
                                — {{ __('common.select') ?? 'Select' }} —
                            </option>

                            @foreach($courses as $c)
                                <option
                                    value="{{ $c->id }}"
                                    @selected(old('course_id') == $c->id)
                                >
                                    {{ $c->code }} — {{ $c->name }}
                                    — {{ $c->program?->name ?? '-' }}
                                    — {{ __('courses.fields.level') }}: {{ $c->level ?? '-' }}
                                </option>
                            @endforeach
                        </select>

                        @error('course_id')
                            <p class="rc-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Registration Details --}}
            <section class="rc-section">

                <div class="flex items-center gap-3 mb-6">
                    <div class="rc-section-icon">
                        <x-icon name="clipboard-list" :size="19" />
                    </div>

                    <div>
                        <h3 class="font-bold text-base">
                            تفاصيل التسجيل
                        </h3>
                        <p class="text-xs rc-muted mt-1">
                            تحديد الفصل والتاريخ والحالة الأكاديمية
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Semester --}}
                    <div>
                        <label class="rc-label" for="semester_id">
                            {{ __('registrations.fields.semester') }}
                            <span class="rc-required">*</span>
                        </label>

                        <select
                            id="semester_id"
                            name="semester_id"
                            class="rc-field"
                            required
                        >
                            <option value="">
                                — {{ __('common.select') ?? 'Select' }} —
                            </option>

                            @foreach($semesters as $s)
                                <option
                                    value="{{ $s->id }}"
                                    @selected(old('semester_id') == $s->id)
                                >
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('semester_id')
                            <p class="rc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Registration Date --}}
                    <div>
                        <label class="rc-label" for="registered_at">
                            {{ __('registrations.fields.registered_at') }}
                        </label>

                        <input
                            type="date"
                            id="registered_at"
                            name="registered_at"
                            value="{{ old('registered_at', now()->toDateString()) }}"
                            class="rc-field"
                        >

                        @error('registered_at')
                            <p class="rc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="md:col-span-2">
                        <label class="rc-label" for="status">
                            {{ __('registrations.fields.status') }}
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="rc-field"
                        >
                            @foreach(\App\Enums\RegistrationStatus::cases() as $case)
                                <option
                                    value="{{ $case->value }}"
                                    @selected(old('status', 'registered') === $case->value)
                                >
                                    {{ __('registrations.statuses.' . $case->value) }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <p class="rc-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Actions --}}
            <div class="rc-footer">
                <div class="flex flex-wrap items-center gap-3">
                    <x-button type="submit" variant="primary">
                        <x-icon name="save" :size="16" />
                        {{ __('registrations.actions.save') }}
                    </x-button>

                    <x-button
                        variant="secondary"
                        :href="route('registrar.registrations.index')"
                    >
                        {{ __('registrations.actions.cancel') }}
                    </x-button>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
