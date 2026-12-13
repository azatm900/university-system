<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $student = $user->student;

        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ];

        if ($student) {
            $rules['photo'] = [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ];
        }

        $data = $request->validate($rules);

        $photo = $data['photo'] ?? null;
        unset($data['photo']);

        $user->update($data);

        if ($student && $photo) {
            $oldPhoto = $student->photo;

            $newPhoto = $photo->store('students/photos', 'public');

            $student->update([
                'photo' => $newPhoto,
            ]);

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', __('profile.messages.updated'));
    }

    public function changePassword(): View
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update(['password' => $data['password']]);

        return redirect()
            ->route('profile.password')
            ->with('success', __('profile.messages.password_updated'));
    }
}