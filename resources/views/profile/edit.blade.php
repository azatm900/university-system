@extends('layouts.app')

@section('title', __('profile.edit.title'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-page-header :title="__('profile.edit.title')" :subtitle="__('profile.edit.subtitle')" />

    <x-card :title="__('profile.edit.account_info')" icon="user">
        <form method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    {{ __('profile.fields.name') }}
                </label>
                <input id="name" name="name" type="text"
                       value="{{ old('name', $user->name) }}"
                       required autocomplete="name"
                       class="input @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    {{ __('profile.fields.email') }}
                </label>
                <input id="email" name="email" type="email"
                       value="{{ old('email', $user->email) }}"
                       required autocomplete="email"
                       class="input @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            @if($user->student)
                <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100 mb-1">
                        الصورة الشخصية
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                        أضف صورة شخصية واضحة لاستخدامها في بطاقتك الجامعية.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-5">
                        <div class="w-32 h-32 shrink-0 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                            <img
                                id="photo-preview"
                                src="{{ $user->student->photo ? asset('storage/' . $user->student->photo) : '' }}"
                                alt="الصورة الشخصية"
                                class="w-full h-full object-cover {{ $user->student->photo ? '' : 'hidden' }}"
                            >

                            <span
                                id="photo-placeholder"
                                class="text-sm text-gray-400 text-center px-3 {{ $user->student->photo ? 'hidden' : '' }}"
                            >
                                لا توجد صورة شخصية
                            </span>
                        </div>

                        <div class="flex-1 w-full">
                            <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                اختيار الصورة
                            </label>

                            <input
                                id="photo"
                                name="photo"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                class="block w-full text-sm text-gray-600 dark:text-gray-300
                                       file:me-3 file:py-2 file:px-4 file:rounded-lg
                                       file:border-0 file:text-sm file:font-medium
                                       file:bg-gray-100 file:text-gray-700
                                       dark:file:bg-gray-700 dark:file:text-gray-200
                                       hover:file:bg-gray-200 dark:hover:file:bg-gray-600
                                       @error('photo') border border-red-500 rounded-lg @enderror"
                            >

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                الصيغ المسموحة: JPG، JPEG، PNG، WEBP. الحد الأقصى: 2 ميغابايت.
                            </p>

                            @error('photo')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <x-button type="submit" variant="primary">
                    {{ __('profile.actions.save') }}
                </x-button>
                <x-button variant="secondary" :href="route('profile.password')">
                    {{ __('profile.edit.change_password_cta') }}
                </x-button>
            </div>
        </form>
    </x-card>
</div>

@if($user->student)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('photo');
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('photo-placeholder');

            if (!input || !preview || !placeholder) {
                return;
            }

            input.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };

                reader.readAsDataURL(file);
            });
        });
    </script>
@endif
@endsection