<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $request->merge([
            'phone' => User::normalizeMoroccanPhone($request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+212[5-7]\d{8}$/D',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $oldAvatar = $user->avatar_path;
        if ($request->hasFile('avatar')) {
            $data['avatar_path'] = $request->file('avatar')->storePublicly('avatars', 'public');
        }
        unset($data['avatar']);

        $user->update($data);

        if ($oldAvatar && isset($data['avatar_path'])) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return back()->with('success', 'Votre profil a été mis à jour.');
    }
}
