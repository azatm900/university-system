@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@section('content')
<div class="max-w-md mx-auto mt-8 animate-fade-in-up">
    <x-card title="تغيير كلمة المرور" icon="lock">
        <div class="mb-5 text-sm" style="color: var(--text)">
            <p class="mb-2 font-semibold">مرحباً بك في بوابة الطالب.</p>
            <p class="text-muted">
                كلمة المرور الحالية مؤقتة. يجب عليك إنشاء كلمة مرور جديدة قبل متابعة استخدام النظام.
            </p>
        </div>

        <form method="POST" action="{{ route('student.password.update') }}" class="space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="password" class="block text-sm font-medium mb-1.5">
                    كلمة المرور الجديدة
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    autofocus
                    class="input @error('password') border-red-500 @enderror"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-muted">يجب ألا تقل كلمة المرور عن 8 أحرف.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1.5">
                    تأكيد كلمة المرور الجديدة
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="input"
                >
            </div>

            <div class="pt-2">
                <x-button type="submit" variant="primary">
                    حفظ كلمة المرور والمتابعة
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
