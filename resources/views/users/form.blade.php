@php $isEdit = isset($user); @endphp

<div class="space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Nama Lengkap</label>
                <input name="nama" value="{{ old('nama', $user->nama ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Username</label>
                <input name="username" value="{{ old('username', $user->username ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Role / Peran</label>
                <select name="role_id" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id_role }}" @selected(old('role_id', $user->role_id ?? '') == $role->id_role)>{{ ucfirst($role->nama_role) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Kelas (Khusus Siswa)</label>
                <input name="kelas" value="{{ old('kelas', $user->kelas ?? '') }}" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: XI IPA 2">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">NIP (Khusus Guru)</label>
                <input name="nip" value="{{ old('nip', $user->nip ?? '') }}" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: 19850115...">
            </div>
        </div>
    </div>
</div>
