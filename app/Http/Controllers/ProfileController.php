<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        // Ambil model User langsung
        $user = User::findOrFail(Auth::id());
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        // Ambil model User langsung
        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id_user, 'id_user')
            ],
            'password' => 'nullable|string|min:6',
        ]);

        $user->nama = $validated['nama'];
        $user->username = $validated['username'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
