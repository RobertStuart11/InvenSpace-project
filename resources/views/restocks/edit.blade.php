@extends('layouts.app')

@section('title', 'Edit Jadwal Restock')
@section('subtitle', 'Perbarui jadwal pengadaan barang')

@section('content')
<form method="POST" action="{{ route('preview.restocks.update', $schedule->id_jadwal) }}" class="max-w-2xl space-y-4">
    @csrf
    @method('PUT')
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div>
            <label for="id_barang" class="text-xs font-medium text-slate-600">Barang</label>
            <select id="id_barang" name="id_barang" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                @foreach($items as $item)
                    <option value="{{ $item->id_barang }}" @selected((string) old('id_barang', $schedule->id_barang) === (string) $item->id_barang)>
                        {{ $item->kode_barang }} — {{ $item->nama_barang }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="jumlah" class="text-xs font-medium text-slate-600">Jumlah</label>
                <input id="jumlah" type="number" name="jumlah" min="1" max="4294967295" value="{{ old('jumlah', $schedule->jumlah) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
            </div>
            <div>
                <label for="sumber_barang" class="text-xs font-medium text-slate-600">Sumber Barang</label>
                <input id="sumber_barang" name="sumber_barang" maxlength="255" value="{{ old('sumber_barang', $schedule->sumber_barang) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="frekuensi" class="text-xs font-medium text-slate-600">Frekuensi</label>
                <select id="frekuensi" name="frekuensi" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                    <option value="3_hari" @selected(old('frekuensi', $schedule->frekuensi) === '3_hari')>Setiap 3 hari</option>
                    <option value="mingguan" @selected(old('frekuensi', $schedule->frekuensi) === 'mingguan')>Setiap minggu</option>
                    <option value="bulanan" @selected(old('frekuensi', $schedule->frekuensi) === 'bulanan')>Setiap bulan</option>
                </select>
            </div>
            <div>
                <label for="tanggal_mulai" class="text-xs font-medium text-slate-600">Tanggal Mulai</label>
                <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $schedule->tanggal_mulai->toDateString()) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
            </div>
        </div>
        <div>
            <label for="status" class="text-xs font-medium text-slate-600">Status</label>
            <select id="status" name="status" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                <option value="aktif" @selected(old('status', $schedule->status) === 'aktif')>Aktif</option>
                <option value="selesai" @selected(old('status', $schedule->status) === 'selesai')>Selesai</option>
            </select>
        </div>
    </div>
    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.restocks') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Simpan Perubahan</button>
    </div>
</form>
@endsection
