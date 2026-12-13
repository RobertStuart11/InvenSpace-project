@php $isEdit = isset($item); @endphp

<div class="space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Kode Barang</label>
                <input name="kode_barang" value="{{ old('kode_barang', $item->kode_barang ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="INV-XXX">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Kategori</label>
                <select name="kategori" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    @foreach($categories as $c)
                        <option value="{{ $c }}" @selected(old('kategori', $item->kategori ?? '') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Nama Barang</label>
            <input name="nama_barang" value="{{ old('nama_barang', $item->nama_barang ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: Proyektor Epson X500">
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <label class="text-xs font-medium text-slate-600">Stok</label>
                {{-- Ubah type menjadi text dan tambahkan oninput --}}
                <input type="text" name="stok_total" oninput="formatRibuan(this)" value="{{ old('stok_total', $item->stok_total ?? 0) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Stok Min.</label>
                {{-- Ubah type menjadi text dan tambahkan oninput --}}
                <input type="text" name="stok_minimum" oninput="formatRibuan(this)" value="{{ old('stok_minimum', $item->stok_minimum ?? 0) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Satuan</label>
                <input name="satuan" value="{{ old('satuan', $item->satuan ?? 'unit') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600">Kondisi</label>
                <select name="kondisi" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    <option value="baik" @selected(old('kondisi', $item->kondisi ?? 'baik') === 'baik')>Baik</option>
                    <option value="rusak" @selected(old('kondisi', $item->kondisi ?? '') === 'rusak')>Rusak</option>
                    <option value="hilang" @selected(old('kondisi', $item->kondisi ?? '') === 'hilang')>Hilang</option>
                </select>
            </div>
        </div>
    </div>
</div>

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
