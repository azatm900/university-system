<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    public function showResetForm(): View
    {
        return view('auth.reset-password');
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $email = mb_strtolower(trim($request->email));

        $key = 'password-reset-verify:' . hash(
            'sha256',
            $email . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'code' => 'تجاوزت عدد محاولات إدخال الرمز. حاول لاحقاً.',
            ])->onlyInput('email');
        }

        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (
            ! $resetRecord
            || ! $resetRecord->created_at
            || now()->diffInSeconds($resetRecord->created_at) > 600
            || ! Hash::check($request->code, $resetRecord->token)
        ) {
            RateLimiter::hit($key, 900);

            return back()->withErrors([
                'code' => 'رمز التحقق غير صحيح أو انتهت صلاحيته.',
            ])->onlyInput('email');
        }

        $user = DB::table('users')
            ->where('email', $email)
            ->whereNull('deleted_at')
            ->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'تعذر إكمال عملية استعادة كلمة المرور.',
            ])->onlyInput('email');
        }

        DB::transaction(function () use ($email, $request, $user) {
            $record = DB::table('password_reset_tokens')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (
                ! $record
                || ! Hash::check($request->code, $record->token)
                || ! $record->created_at
                || now()->diffInSeconds($record->created_at) > 600
            ) {
                abort(422, 'رمز التحقق غير صالح أو انتهت صلاحيته.');
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                    'updated_at' => now(),
                ]);

            DB::table('password_reset_tokens')
                ->where('email', $email)
                ->delete();
        });

        RateLimiter::clear($key);

        $resetUser = \App\Models\User::find($user->id);

        if ($resetUser) {
            event(new PasswordReset($resetUser));
        }

        return redirect()->route('login')
            ->with('status', 'تم تغيير كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن.');
    }
}