@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<form method="POST" action="{{ route('preview.loans.store') }}" class="max-w-3xl space-y-4">
    @csrf

    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Tanggal Mulai</label>
                <input type="date" name="tanggal_ajuan" min="{{ today()->toDateString() }}" value="{{ old('tanggal_ajuan') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Tanggal Selesai</label>
                <input type="date" name="tanggal_kembali_rencana" min="{{ today()->toDateString() }}" value="{{ old('tanggal_kembali_rencana') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Tujuan Peminjaman</label>
            <textarea name="tujuan" required rows="3" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: presentasi kelas XI IPA 2...">{{ old('tujuan') }}</textarea>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Barang yang Dipinjam</h2>
            <p class="text-xs text-slate-500">Isi jumlah lebih dari 0 pada barang yang ingin dipinjam.</p>
        </div>
        <div class="p-5 divide-y divide-slate-100">
            @foreach($items as $item)
                <div class="grid grid-cols-12 gap-3 items-center py-3 first:pt-0 last:pb-0">
                    <div class="col-span-8 min-w-0">
                        <div class="text-sm font-medium text-slate-800 truncate">{{ $item->nama_barang }}</div>
                        <div class="text-xs text-slate-500">{{ $item->kode_barang }} · stok tersedia {{ $item->stok_total }}</div>
                    </div>
                    <div class="col-span-4">
                        {{-- Ubah tipe menjadi text dan tambahkan oninput --}}
                        <input type="text" name="items[{{ $item->id_barang }}]" oninput="formatRibuan(this)" placeholder="0" value="{{ old('items.' . $item->id_barang, request('item_id') == $item->id_barang ? 1 : '') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-right focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('preview.loans') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Kirim Pengajuan</button>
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
