
@extends('layouts.app')

@section('title', __('registrations.title'))

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <x-page-header
        :title="__('registrations.title')"
        :subtitle="__('registrations.subtitle')"
    >
        <x-button variant="primary" :href="route('registrar.registrations.create')">
            <x-icon name="plus" :size="16" />
            {{ __('registrations.actions.create') }}
        </x-button>
    </x-page-header>

    {{-- Filters --}}
    <x-card class="overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h3 class="font-semibold text-base">
                    <x-icon name="filter" :size="17" class="inline-block" />
                    {{ __('registrations.filters.title') }}
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('registrations.subtitle') }}
                </p>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('registrar.registrations.index') }}"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4"
        >
            {{-- Student Search --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label for="search" class="block text-sm font-medium">
                    البحث عن الطالب
                </label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="input w-full"
                    placeholder="أدخل الاسم أو الرقم الجامعي..."
                >
            </div>

            {{-- Student Filter --}}
            <div class="space-y-1.5">
                <label for="student_id" class="block text-sm font-medium">
                    {{ __('registrations.fields.student') }}
                </label>

                <select id="student_id" name="student_id" class="input w-full">
                    <option value="">
                        {{ __('registrations.filters.all') }}
                    </option>

                    @foreach($students as $st)
                        <option
                            value="{{ $st->id }}"
                            @selected(request('student_id') == $st->id)
                        >
                            {{ $st->display_name }}
                            @if($st->student_number)
                                — {{ $st->student_number }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Course Filter --}}
            <div class="space-y-1.5">
                <label for="course_id" class="block text-sm font-medium">
                    {{ __('registrations.fields.course') }}
                </label>

                <select id="course_id" name="course_id" class="input w-full">
                    <option value="">
                        {{ __('registrations.filters.all') }}
                    </option>

                    @foreach($courses as $c)
                        <option
                            value="{{ $c->id }}"
                            @selected(request('course_id') == $c->id)
                        >
                            {{ $c->code }} — {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Semester Filter --}}
            <div class="space-y-1.5">
                <label for="semester_id" class="block text-sm font-medium">
                    {{ __('registrations.fields.semester') }}
                </label>

                <select id="semester_id" name="semester_id" class="input w-full">
                    <option value="">
                        {{ __('registrations.filters.all') }}
                    </option>

                    @foreach($semesters as $s)
                        <option
                            value="{{ $s->id }}"
                            @selected(request('semester_id') == $s->id)
                        >
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status Filter --}}
            <div class="space-y-1.5">
                <label for="status" class="block text-sm font-medium">
                    {{ __('registrations.fields.status') }}
                </label>

                <select id="status" name="status" class="input w-full">
                    <option value="">
                        {{ __('registrations.filters.all') }}
                    </option>

                    @foreach(\App\Enums\RegistrationStatus::cases() as $case)
                        <option
                            value="{{ $case->value }}"
                            @selected(request('status') === $case->value)
                        >
                            {{ __('registrations.statuses.' . $case->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Actions --}}
            <div class="sm:col-span-2 xl:col-span-4 flex flex-wrap items-center gap-2 pt-2 border-t border-gray-200 dark:border-gray-700">
                <x-button type="submit" variant="primary" size="sm">
                    <x-icon name="search" :size="16" />
                    {{ __('common.search') ?? 'Search' }}
                </x-button>

                <x-button
                    variant="secondary"
                    size="sm"
                    :href="route('registrar.registrations.index')"
                >
                    <x-icon name="rotate-ccw" :size="16" />
                    {{ __('common.reset') ?? 'Reset' }}
                </x-button>
            </div>
        </form>
    </x-card>

    {{-- Registrations Table --}}
    <x-table-wrapper>
        @if($registrations->isEmpty())

            <x-empty-state
                icon="📋"
                :title="__('registrations.empty.title')"
                :description="__('registrations.empty.description')"
            />

        @else

            <div class="overflow-x-auto">
                <table class="table w-full min-w-[1050px]">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap">#</th>
                            <th class="whitespace-nowrap">
                                {{ __('registrations.fields.student') }}
                            </th>
                            <th class="whitespace-nowrap">
                                {{ __('registrations.fields.course') }}
                            </th>
                            <th class="whitespace-nowrap">
                                {{ __('registrations.fields.semester') }}
                            </th>
                            <th class="whitespace-nowrap">
                                {{ __('registrations.fields.registered_at') }}
                            </th>
                            <th class="whitespace-nowrap">
                                {{ __('registrations.fields.status') }}
                            </th>
                            <th class="whitespace-nowrap">
                                {{ __('common.actions') ?? 'Actions' }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($registrations as $reg)
                            <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/50">

                                {{-- Registration ID --}}
                                <td class="font-semibold text-gray-500">
                                    #{{ $reg->id }}
                                </td>

                                {{-- Student Information --}}
                                <td>
                                    <div class="flex flex-col gap-1 min-w-[190px]">
                                        <span class="font-semibold">
                                            {{ $reg->student?->display_name ?? '-' }}
                                        </span>

                                        <span class="text-xs text-gray-500">
                                            <x-icon name="id-card" :size="13" class="inline-block" />
                                            {{ $reg->student?->student_number ?? '-' }}
                                        </span>

                                        <span class="text-xs text-gray-500">
                                            <x-icon name="graduation-cap" :size="13" class="inline-block" />
                                            {{ $reg->student?->program?->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Course Information --}}
                                <td>
                                    <div class="flex flex-col gap-1 min-w-[200px]">
                                        <span class="font-semibold">
                                            {{ $reg->course?->code ?? '-' }}
                                        </span>

                                        <span class="text-sm">
                                            {{ $reg->course?->name ?? '-' }}
                                        </span>

                                        <span class="text-xs text-gray-500">
                                            {{ $reg->course?->program?->name ?? '-' }}
                                        </span>

                                        @if($reg->course?->level)
                                            <span class="text-xs text-gray-500">
                                                <x-icon name="layers" :size="13" class="inline-block" />
                                                {{ __('courses.fields.level') }}:
                                                {{ $reg->course->level }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Semester --}}
                                <td class="whitespace-nowrap">
                                    <span class="text-sm font-medium">
                                        {{ $reg->semester?->name ?? '-' }}
                                    </span>
                                </td>

                                {{-- Registration Date --}}
                                <td class="whitespace-nowrap">
                                    <span class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $reg->registered_at?->format('Y-m-d') ?? '-' }}
                                    </span>
                                </td>

                                {{-- Registration Status --}}
                                <td>
                                    <x-badge
                                        :color="match($reg->status?->value) {
                                            'completed' => 'success',
                                            'dropped' => 'warning',
                                            default => 'primary'
                                        }"
                                    >
                                        {{ __('registrations.statuses.' . ($reg->status?->value ?? 'registered')) }}
                                    </x-badge>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="flex items-center gap-1.5">

                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('registrar.registrations.show', $reg)"
                                        >
                                            <x-icon name="eye" :size="16" />
                                        </x-button>

                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('registrar.registrations.edit', $reg)"
                                        >
                                            <x-icon name="pencil" :size="16" />
                                        </x-button>

                                        <form
                                            method="POST"
                                            action="{{ route('registrar.registrations.destroy', $reg) }}"
                                            onsubmit="return confirm('{{ __('registrations.messages.confirm_delete') }}')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <x-button
                                                type="submit"
                                                variant="secondary"
                                                size="sm"
                                            >
                                                <x-icon name="trash" :size="16" />
                                            </x-button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <x-slot name="footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-gray-500">
                        {{ $registrations->firstItem() ?? 0 }}
                        -
                        {{ $registrations->lastItem() ?? 0 }}
                        / {{ $registrations->total() }}
                    </p>

                    {{ $registrations->links() }}
                </div>
            </x-slot>

        @endif
    </x-table-wrapper>

</div>
@endsection
