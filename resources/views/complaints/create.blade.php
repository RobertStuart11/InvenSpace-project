@extends('layouts.app')

@section('title', 'Buat Komplain')
@section('subtitle', 'Laporkan masalah terkait barang atau peminjaman')

@section('content')
<form method="POST" action="{{ route('preview.complaints.store') }}" class="max-w-2xl space-y-4">
    @csrf
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div>
            <label for="id_barang" class="text-xs font-medium text-slate-600">Barang yang Dikomplain (opsional)</label>
            <select id="id_barang" name="id_barang" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                <option value="">— Tidak terkait barang —</option>
                @foreach($items as $item)
                    <option value="{{ $item->id_barang }}" @selected(old('id_barang') == $item->id_barang)>{{ $item->kode_barang }} — {{ $item->nama_barang }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Terkait Peminjaman (opsional)</label>
            <select name="id_peminjaman" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white">
                <option value="">— Tidak terkait peminjaman —</option>
                @foreach($loans as $loan)
                    <option value="{{ $loan->id_peminjaman }}" @selected(old('id_peminjaman') == $loan->id_peminjaman)>{{ $loan->code }} — {{ $loan->items }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Judul Komplain</label>
            <input name="judul" value="{{ old('judul') }}" required class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Contoh: Proyektor tidak menyala">
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Prioritas</label>
            <div class="flex gap-2 mt-1">
                @foreach(['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $value => $label)
                    <label class="flex flex-1 items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="prioritas" value="{{ $value }}" @checked(old('prioritas') === $value) required class="h-4 w-4 accent-indigo-600">
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-600">Deskripsi Masalah</label>
            <textarea name="isi" required rows="4" class="mt-1 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Jelaskan detail masalah...">{{ old('isi') }}</textarea>
        </div>
    </div>
    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('preview.complaints') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Kirim Komplain</button>
    </div>
</form>
@endsection
