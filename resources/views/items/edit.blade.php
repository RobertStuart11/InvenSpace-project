@extends('layouts.app')
@section('title', 'Edit Barang')
@section('subtitle', 'Ubah data inventaris: ' . $item->name)

@section('content')
<form method="POST" action="{{ route('preview.items.update', $item->id_barang) }}" class="max-w-2xl space-y-4">
    @csrf
    @method('PUT')
    @include('items.form', ['item' => $item, 'categories' => $categories])
    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.items') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Perbarui</button>
    </div>
</form>
@endsection
