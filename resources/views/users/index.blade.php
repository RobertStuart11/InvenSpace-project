@extends('layouts.app')

@section('title', 'Pengguna')
@section('subtitle', 'Kelola akun admin, guru, dan siswa')

@section('actions')
    <a href="{{ route('preview.users.create') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
        <x-icon name="plus" class="w-4 h-4" /> Tambah Pengguna
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="text-left font-medium px-5 py-3">Nama</th>
                <th class="text-left font-medium px-5 py-3">Username</th>
                <th class="text-left font-medium px-5 py-3">Peran</th>
                <th class="text-left font-medium px-5 py-3">Kelas / NIP</th>
                <th class="text-right font-medium px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-semibold text-slate-600">
                                {{ strtoupper(substr($u->nama, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-slate-800 truncate">{{ $u->nama }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $u->username }}</td>
                    <td class="px-5 py-3"><x-badge :status="$u->role->nama_role" /></td>
                    <td class="px-5 py-3 text-slate-600">{{ $u->kelas ?? $u->nip ?? '—' }}</td>
                    <td class="px-5 py-3 text-right">
                        <div class="inline-flex gap-1">
                            <a href="{{ route('preview.users.edit', $u->id_user) }}" class="p-1.5 rounded-md hover:bg-slate-100 text-slate-500" title="Edit pengguna">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                            <form method="POST" action="{{ route('preview.users.destroy', $u->id_user) }}" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md hover:bg-rose-50 text-rose-500" title="Hapus pengguna">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
