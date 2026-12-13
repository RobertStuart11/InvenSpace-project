@php $isEdit = isset($schedule); @endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
    <div>
        <label class="text-xs font-medium text-slate-600">Pilih Barang</label>
        <select name="id_barang" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
            <option value="">-- Pilih Barang --</option>
            @foreach($items as $item)
                <option value="{{ $item->id_barang }}" @selected(old('id_barang', $schedule->id_barang ?? '') == $item->id_barang)>{{ $item->kode_barang }} - {{ $item->nama_barang }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="text-xs font-medium text-slate-600">Jumlah Pengadaan</label>
            {{-- Ubah tipe jadi text dan tambahkan oninput --}}
            <input type="text" name="jumlah" oninput="formatRibuan(this)" value="{{ old('jumlah', $schedule->jumlah ?? 1) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Sumber Barang (Asal)</label>
            <input name="sumber_barang" value="{{ old('sumber_barang', $schedule->sumber_barang ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: Dana BOS / Toko ABC">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="text-xs font-medium text-slate-600">Tenggat Waktu Barang Tiba</label>
            <input type="date" name="tenggat_waktu" value="{{ old('tenggat_waktu', $isEdit && $schedule->tenggat_waktu ? $schedule->tenggat_waktu->format('Y-m-d') : date('Y-m-d')) }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Metode Pengiriman</label>
            <input name="metode_pengiriman" value="{{ old('metode_pengiriman', $schedule->metode_pengiriman ?? '') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: JNE / Kurir Toko / Ambil Sendiri">
        </div>
    </div>
</div>

{{-- Script formatRibuan --}}
<script>
    function formatRibuan(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        if (value !== '') {
            input.value = new Intl.NumberFormat('id-ID').format(value);
        } else {
            input.value = '';
        }
    }
</script>
