<?php

namespace App\Http\Controllers\Student;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StudentPasswordController extends Controller
{
    public function edit(): View
    {
        abort_unless(
            auth()->user()?->role === UserRole::Student,
            403
        );

        return view('student.change-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === UserRole::Student,
            403
        );

        $data = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'must_change_password' => false,
        ])->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }
}
