@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
<form method="POST" action="{{ route('preview.users.update', $user->id_user) }}" class="max-w-2xl space-y-4">
    @csrf
    @method('PUT')
    @include('users.form', ['user' => $user, 'roles' => $roles])
    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.users') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Perbarui Pengguna</button>
    </div>
</form>
@endsection
