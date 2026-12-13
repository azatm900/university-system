<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = mb_strtolower(trim($request->email));

        $key = 'password-reset-otp:' . hash(
            'sha256',
            $email . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors([
                'email' => 'تجاوزت عدد محاولات طلب الرمز. حاول لاحقاً.',
            ]);
        }

        RateLimiter::hit($key, 900);

        $userExists = DB::table('users')
            ->where('email', $email)
            ->whereNull('deleted_at')
            ->exists();

        if ($userExists) {
            $code = (string) random_int(100000, 999999);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($code),
                    'created_at' => now(),
                ]
            );

            Mail::raw(
                "رمز استعادة كلمة المرور الخاص بك هو: {$code}\n\n"
                . "صلاحية الرمز 10 دقائق فقط.\n"
                . "إذا لم تطلب استعادة كلمة المرور، فتجاهل هذه الرسالة.",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('رمز استعادة كلمة المرور');
                }
            );
        }

        return redirect()
    ->route('password.reset', ['email' => $email])
    ->with('status', 'إذا كان البريد مسجلاً لدينا، فستصلك رسالة تحتوي على رمز استعادة كلمة المرور.');
    }
}