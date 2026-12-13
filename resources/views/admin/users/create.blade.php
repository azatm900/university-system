
@extends('layouts.app')

@section('title', __('users.create.title'))

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <x-page-header :title="__('users.create.title')" :subtitle="__('users.create.subtitle')">
        <x-button variant="secondary" :href="route('admin.users.index')">
            {{ __('users.actions.back') }}
        </x-button>
    </x-page-header>

    <x-card :title="__('users.create.title')" padding="p-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    {{ __('users.fields.name') }}
                </label>
                <input id="name" name="name" type="text"
                       value="{{ old('name') }}" required
                       class="input w-full @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    {{ __('users.fields.email') }}
                </label>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}" required
                       class="input w-full @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    {{ __('users.fields.password') }}
                </label>
                <input id="password" name="password" type="password"
                       required minlength="8"
                       class="input w-full @error('password') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">
                    {{ __('users.hints.password') }}
                </p>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Administrative unit --}}
            <div>
                <label for="unit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    الوحدة الإدارية
                </label>

                <select id="unit" name="unit" required
                        class="input w-full @error('unit') border-red-500 @enderror">
                    <option value="">اختر الوحدة الإدارية</option>
                    <option value="registrar" @selected(old('unit') === 'registrar')>
                        وحدة المسجل
                    </option>
                    <option value="finance" @selected(old('unit') === 'finance')>
                        وحدة المالية
                    </option>
                    <option value="results" @selected(old('unit') === 'results')>
                        وحدة النتائج
                    </option>
                </select>

                @error('unit')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Position --}}
            <div>
                <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    المنصب الوظيفي
                </label>

                <select id="position" name="position" required
                        class="input w-full @error('position') border-red-500 @enderror">
                    <option value="">اختر المنصب</option>
                    <option value="manager" @selected(old('position') === 'manager')>
                        مدير الوحدة
                    </option>
                    <option value="employee" @selected(old('position') === 'employee')>
                        موظف الوحدة
                    </option>
                </select>

                @error('position')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role value generated from unit and position --}}
            <input type="hidden" name="role" id="role">

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', true))
                           class="w-4 h-4 rounded">
                    <span class="text-sm text-gray-700 dark:text-gray-300">
                        {{ __('users.fields.is_active') }}
                    </span>
                </label>
            </div>

            <div class="flex gap-3">
                <x-button type="submit" variant="primary">
                    {{ __('users.actions.save') }}
                </x-button>

                <x-button variant="secondary" :href="route('admin.users.index')">
                    {{ __('users.actions.cancel') }}
                </x-button>
            </div>
        </form>
    </x-card>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const unit = document.getElementById('unit');
    const position = document.getElementById('position');
    const role = document.getElementById('role');

    function updateRole() {
        const selectedUnit = unit.value;
        const selectedPosition = position.value;

        const roles = {
            registrar: {
                manager: 'registrar_manager',
                employee: 'registrar'
            },
            finance: {
                manager: 'finance',
                employee: 'finance'
            },
            results: {
                manager: 'results_manager',
                employee: 'results'
            }
        };

        role.value = roles[selectedUnit]?.[selectedPosition] ?? '';
    }

    unit.addEventListener('change', updateRole);
    position.addEventListener('change', updateRole);

    updateRole();
});
</script>
@endsection
