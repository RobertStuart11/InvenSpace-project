@extends('layouts.app')
@section('title', 'Buat Request Barang')

@section('content')
<form method="POST" action="{{ route('preview.requests.store') }}" class="max-w-xl space-y-4">
    @csrf
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div>
            <label class="text-xs font-medium text-slate-600">Pilih Barang atau Ketik Baru</label>
            <select name="id_barang" id="pilih_barang" onchange="toggleBarangBaru()" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                <option value="">-- Pilih Barang dari Daftar --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id_barang }}" @selected(old('id_barang') == $item->id_barang)>{{ $item->nama_barang }} (Sisa: {{ $item->stok_total }})</option>
                @endforeach
                <option value="baru" @selected(old('id_barang') == 'baru')>➕ Lainnya (Ketik Nama Barang Baru)</option>
            </select>
        </div>

        {{-- Input Barang Baru (Tersembunyi secara default) --}}
        <div id="input_barang_baru" class="hidden">
            <label class="text-xs font-medium text-slate-600">Nama Barang Baru</label>
            <input type="text" name="nama_barang_baru" id="nama_barang_baru" value="{{ old('nama_barang_baru') }}" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: Lambang Burung Garuda">
        </div>

        <div>
            <label class="text-xs font-medium text-slate-600">Jumlah yang Diminta</label>
            {{-- Ubah type="number" menjadi type="text" dan tambahkan oninput --}}
            <input type="text" name="jumlah_diminta" oninput="formatRibuan(this)" value="{{ old('jumlah_diminta') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: 15">
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Alasan Request (Kenapa butuh barang ini?)</label>
            <textarea name="catatan" required rows="3" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none" placeholder="Contoh: Lambang Garuda untuk dekorasi kelas XII.">{{ old('catatan') }}</textarea>
        </div>
    </div>
    <div class="flex justify-end gap-2">
        <a href="{{ route('preview.requests') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Kirim ke Admin</button>
    </div>
</form>

<script>
    function toggleBarangBaru() {
        const select = document.getElementById('pilih_barang');
        const inputContainer = document.getElementById('input_barang_baru');
        const inputField = document.getElementById('nama_barang_baru');

        if (select.value === 'baru') {
            inputContainer.classList.remove('hidden');
            inputField.required = true; // Wajib diisi jika memilih barang baru
            inputField.focus();
        } else {
            inputContainer.classList.add('hidden');
            inputField.required = false;
            inputField.value = ''; // Kosongkan jika batal
        }
    }

    // Jalankan saat halaman dimuat (untuk menangani old() input saat validasi gagal)
    document.addEventListener('DOMContentLoaded', toggleBarangBaru);
</script>

<script>
    function toggleBarangBaru() {
        const select = document.getElementById('pilih_barang');
        const inputContainer = document.getElementById('input_barang_baru');
        const inputField = document.getElementById('nama_barang_baru');

        if (select.value === 'baru') {
            inputContainer.classList.remove('hidden');
            inputField.required = true;
            inputField.focus();
        } else {
            inputContainer.classList.add('hidden');
            inputField.required = false;
            inputField.value = '';
        }
    }

    function formatRibuan(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        input.value = value !== '' ? new Intl.NumberFormat('id-ID').format(value) : '';
    }

    document.addEventListener('DOMContentLoaded', toggleBarangBaru);
</script>
@endsection
