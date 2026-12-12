@extends('layouts.app')

@section('title', 'Catat Mutasi Stok')
@section('subtitle', 'Catat barang masuk atau keluar')

@section('content')
<form method="POST" action="{{ route('preview.stock-mutations.store') }}" class="max-w-2xl space-y-4">
    @csrf
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div>
            <label for="id_barang" class="text-xs font-medium text-slate-600">Barang</label>
            <select id="id_barang" name="id_barang" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                <option value="">— Pilih Barang —</option>
                @foreach($items as $item)
                    <option value="{{ $item->id_barang }}" @selected(old('id_barang') == $item->id_barang)>
                        {{ $item->kode_barang }} — {{ $item->nama_barang }} (tersedia {{ $item->stok_tersedia }} {{ $item->satuan }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="tipe" class="text-xs font-medium text-slate-600">Jenis Mutasi</label>
                <select id="tipe" name="tipe" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    <option value="MASUK" @selected(old('tipe') === 'MASUK')>Barang Masuk</option>
                    <option value="KELUAR" @selected(old('tipe') === 'KELUAR')>Barang Keluar</option>
                </select>
            </div>
            <div>
                <label for="jumlah" class="text-xs font-medium text-slate-600">Jumlah</label>
                {{-- Ubah type menjadi text dan tambahkan oninput --}}
                <input id="jumlah" type="text" name="jumlah" oninput="formatRibuan(this)" value="{{ old('jumlah') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: 5">
            </div>
        </div>
        <div>
            <label for="keterangan" class="text-xs font-medium text-slate-600">Keterangan (opsional)</label>
            <input id="keterangan" name="keterangan" value="{{ old('keterangan') }}" maxlength="255" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
        </div>
    </div>
    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.stock-mutations') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Simpan Mutasi</button>
    </div>
</form>

{{-- Script untuk format ribuan --}}
<script>
    function formatRibuan(input) {
        // 1. Hapus semua karakter selain angka
        let value = input.value.replace(/[^0-9]/g, '');

        // 2. Format dengan pemisah titik (Indonesian style)
        if (value !== '') {
            input.value = new Intl.NumberFormat('id-ID').format(value);
        } else {
            input.value = '';
        }
    }
</script>
@endsection
