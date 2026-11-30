<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403, 'Anda tidak memiliki akses ke halaman ini.');

        $users = User::with('role')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403);

        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id_role',
            'kelas' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
        ]);

        User::create($validated);

        return redirect()->route('preview.users')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit($id)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403);

        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403);

        /** @var \App\Models\User $user */
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id_user, 'id_user')],
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|exists:roles,id_role',
            'kelas' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('preview.users')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy($id)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = User::findOrFail(Auth::id());

        abort_if($currentUser->role->nama_role !== 'admin', 403);

        /** @var \App\Models\User $user */
        $user = User::findOrFail($id);

        // Cegah admin menghapus dirinya sendiri
        if ($user->getKey() === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        try {
            $user->delete();
            return back()->with('success', 'Pengguna berhasil dihapus!');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus! Pengguna ini memiliki riwayat peminjaman atau komplain.');
        }
    }
}
