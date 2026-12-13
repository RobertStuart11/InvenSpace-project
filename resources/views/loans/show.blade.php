@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('subtitle', $loan->code)

@section('content')
<div class="max-w-3xl space-y-4">

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-xs text-slate-500">Kode Peminjaman</div>
                <div class="font-mono text-sm font-medium text-slate-800">{{ $loan->code }}</div>
            </div>
            <x-badge :status="$loan->status" />
        </div>

        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <div class="text-xs text-slate-500">Peminjam</div>
                <div class="font-medium text-slate-800">{{ $loan->borrower }}</div>
                <div class="text-xs text-slate-500">{{ $loan->kelas }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Guru Pembimbing</div>
                <div class="font-medium text-slate-800">{{ $loan->guru ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Tanggal Mulai</div>
                <div class="font-medium text-slate-800">{{ $loan->start_date }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Tanggal Selesai</div>
                <div class="font-medium text-slate-800">{{ $loan->end_date }}</div>
            </div>
            <div class="sm:col-span-2">
                <div class="text-xs text-slate-500">Tujuan</div>
                <div class="text-slate-800">{{ $loan->purpose }}</div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Barang yang Dipinjam</h2>
        </div>
        <div class="p-5 text-sm text-slate-700">
            {{ $loan->items }} <span class="text-slate-400">· {{ $loan->items_count }} unit</span>
        </div>
    </div>

    @if(!empty($loan->note))
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-sm text-rose-800">
            <div class="font-medium mb-1">Catatan Penolakan</div>
            {{ $loan->note }}
        </div>
    @endif

    @php $user = auth()->user(); @endphp

    {{-- GURU: setujui / tolak (alasan wajib diisi jika menolak) --}}
    @if($loan->status === 'diajukan' && $user->isGuru())
        <form method="POST" action="{{ route('preview.loans.status', $loan->id_peminjaman) }}" class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            @csrf @method('PATCH')
            <label class="text-xs font-medium text-slate-600">Catatan (wajib diisi jika menolak)</label>
            <textarea name="catatan_validator" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" placeholder="Contoh: stok sedang dipakai untuk ujian">{{ old('catatan_validator') }}</textarea>
            <div class="flex items-center justify-end gap-2">
                <button type="submit" name="action" value="tolak" class="px-4 py-2 rounded-lg border border-rose-200 text-rose-700 text-sm font-medium hover:bg-rose-50">Tolak</button>
                <button type="submit" name="action" value="setujui" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Setujui</button>
            </div>
        </form>
    @endif

    {{-- ADMIN: serahkan barang setelah disetujui guru --}}
    @if($loan->status === 'disetujui' && $user->isAdmin())
        <form method="POST" action="{{ route('preview.loans.handover', $loan->id_peminjaman) }}" class="flex items-center justify-end">
            @csrf @method('PATCH')
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium hover:bg-sky-700">Serahkan Barang</button>
        </form>
    @endif

    {{-- ADMIN: terima pengembalian (opsional: laporkan barang rusak / hilang) --}}
    @if($loan->status === 'dipinjam' && $user->isAdmin())
        <form method="POST" action="{{ route('preview.loans.return', $loan->id_peminjaman) }}" class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
            @csrf @method('PATCH')
            <details>
                <summary class="text-xs font-medium text-slate-600 cursor-pointer">Ada barang rusak atau hilang? (opsional)</summary>
                <div class="mt-3 space-y-2">
                    @foreach($loan->loanItems as $i => $li)
                        <div class="grid grid-cols-12 gap-3 items-center text-sm">
                            <div class="col-span-6 text-slate-700">{{ $li->item?->nama_barang }} <span class="text-slate-400">(dipinjam {{ $li->jumlah_pinjam }})</span></div>
                            <input type="hidden" name="laporan[{{ $i }}][id_barang]" value="{{ $li->id_barang }}">
                            <div class="col-span-3">
                                {{-- Ubah tipe menjadi text dan tambahkan oninput --}}
                                <input type="text" oninput="formatRibuan(this)" name="laporan[{{ $i }}][jumlah_rusak]" placeholder="Rusak" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-right">
                            </div>
                            <div class="col-span-3">
                                {{-- Ubah tipe menjadi text dan tambahkan oninput --}}
                                <input type="text" oninput="formatRibuan(this)" name="laporan[{{ $i }}][jumlah_hilang]" placeholder="Hilang" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-right">
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
            <div class="flex items-center justify-end">
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">Konfirmasi Pengembalian</button>
            </div>
        </form>
    @endif

    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('preview.loans') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>
</div>

{{-- Script untuk format ribuan --}}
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
@endsection
