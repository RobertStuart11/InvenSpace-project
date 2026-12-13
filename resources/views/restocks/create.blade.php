@extends('layouts.app')
@section('title', 'Buat Pesanan Pengadaan')

@section('content')
<form method="POST" action="{{ route('preview.restocks.store') }}" class="max-w-4xl space-y-4">
    @csrf
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Sumber Barang</label>
                <input name="sumber_barang" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Toko / Vendor">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Metode Pengiriman</label>
                <input name="metode_pengiriman" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="JNE / Kurir Toko">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Tenggat Waktu</label>
                <input type="date" name="tenggat_waktu" value="{{ date('Y-m-d') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-800">Daftar Barang yang Dipesan</h3>
            <button type="button" onclick="tambahBaris()" class="px-3 py-1.5 bg-slate-800 text-white text-xs rounded-lg">+ Tambah Baris</button>
        </div>

        <div id="list-barang" class="space-y-3">
            {{-- Baris Pertama --}}
            <div class="flex gap-3 items-center baris-barang">
                <select name="items[0][id_barang]" required class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id_barang }}" @selected((string) old('items.0.id_barang', $prefillItemId) === (string) $item->id_barang)>{{ $item->nama_barang }}</option>
                    @endforeach
                </select>
                <input type="text" name="items[0][jumlah]" oninput="formatRibuan(this)" value="{{ old('items.0.jumlah', $prefillQuantity) }}" required class="w-32 px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Jumlah">
                <button type="button" onclick="hapusBaris(this)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg"><x-icon name="trash" class="w-4 h-4"/></button>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.restocks') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm">Simpan Pesanan</button>
    </div>
</form>

<script>
    let counter = 1;
    function tambahBaris() {
        const container = document.getElementById('list-barang');
        const template = `
            <div class="flex gap-3 items-center baris-barang">
                <select name="items[${counter}][id_barang]" required class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id_barang }}">{{ $item->nama_barang }}</option>
                    @endforeach
                </select>
                <input type="text" name="items[${counter}][jumlah]" oninput="formatRibuan(this)" required class="w-32 px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Jumlah">
                <button type="button" onclick="hapusBaris(this)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg"><x-icon name="trash" class="w-4 h-4"/></button>
            </div>`;
        container.insertAdjacentHTML('beforeend', template);
        counter++;
    }
    function hapusBaris(btn) {
        if (document.querySelectorAll('.baris-barang').length > 1) {
            btn.closest('.baris-barang').remove();
        }
    }
    function formatRibuan(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        input.value = value !== '' ? new Intl.NumberFormat('id-ID').format(value) : '';
    }
</script>
@endsection
