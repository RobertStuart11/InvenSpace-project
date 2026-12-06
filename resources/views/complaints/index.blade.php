@extends('layouts.app')

@section('title', 'Komplain')
@section('subtitle', 'Daftar komplain dari siswa')

@section('actions')
    {{-- Tombol buat komplain hanya muncul untuk siswa --}}
    @if(auth()->user()->role->nama_role === 'siswa')
        <a href="{{ route('preview.complaints.create') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            <x-icon name="plus" class="w-4 h-4" /> Buat Komplain
        </a>
    @endif
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="text-left font-medium px-5 py-3">Kode</th>
                    <th class="text-left font-medium px-5 py-3">Judul</th>
                    <th class="text-left font-medium px-5 py-3">Barang Dikomplain</th>
                    <th class="text-left font-medium px-5 py-3">Pelapor</th>
                    <th class="text-left font-medium px-5 py-3">Prioritas</th>
                    <th class="text-left font-medium px-5 py-3">Status</th>
                    <th class="text-left font-medium px-5 py-3">Tanggal</th>
                    {{-- Tambahan Header Aksi --}}
                    <th class="text-right font-medium px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($complaints as $c)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $c->code }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-slate-800">{{ $c->title }}</div>
                            <div class="text-xs text-slate-500 truncate max-w-xs">{{ $c->description }}</div>
                        </td>
                        <td class="px-5 py-3">
                            @if($c->item)
                                <div class="font-medium text-slate-800">{{ $c->item->nama_barang }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $c->item->kode_barang }}</div>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="text-slate-800">{{ $c->reporter }}</div>
                            <div class="text-xs text-slate-500">{{ $c->kelas }}</div>
                        </td>
                        <td class="px-5 py-3"><x-badge :status="$c->priority" /></td>
                        <td class="px-5 py-3"><x-badge :status="$c->status" /></td>
                        <td class="px-5 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $c->date }}</td>

                        {{-- Tambahan Kolom Aksi --}}
                        <td class="px-5 py-3 text-right">
                            @if(in_array(auth()->user()->role->nama_role, ['admin', 'guru']) && $c->status_komplain === 'diajukan')
                                <form method="POST" action="{{ route('preview.complaints.status', $c->id_komplain) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_komplain" onchange="this.form.submit()" class="text-xs border border-slate-200 rounded-md px-2 py-1.5 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 cursor-pointer">
                                        <option value="">-- Tanggapi --</option>
                                        <option value="diproses">Proses</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="ditolak">Tolak</option>
                                    </select>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
