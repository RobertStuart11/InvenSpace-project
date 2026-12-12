@extends('layouts.app')
@section('title', 'Pesanan Pengadaan')

@section('actions')
    <a href="{{ route('preview.restocks.create') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
        <x-icon name="plus" class="w-4 h-4" /> Buat Pesanan Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="text-left font-medium px-5 py-3">No. Order</th>
                <th class="text-left font-medium px-5 py-3">Sumber & Kurir</th>
                <th class="text-left font-medium px-5 py-3">Total Barang</th>
                <th class="text-left font-medium px-5 py-3">Status</th>
                <th class="text-right font-medium px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($orders as $o)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-bold text-slate-800">#{{ $o->id_order }}</td>
                    <td class="px-5 py-3">
                        <div class="font-medium text-slate-800">{{ $o->sumber_barang }}</div>
                        <div class="text-xs text-slate-500">{{ $o->metode_pengiriman }}</div>
                    </td>
                    <td class="px-5 py-3 text-slate-700">{{ $o->items->count() }} jenis barang</td>
                    <td class="px-5 py-3">
                        @if($o->status === 'pending') <span class="text-amber-600 bg-amber-50 px-2 py-1 rounded text-xs font-bold">Menunggu</span>
                        @elseif($o->status === 'partial') <span class="text-orange-600 bg-orange-50 px-2 py-1 rounded text-xs font-bold">Kurang Kirim</span>
                        @else <span class="text-emerald-600 bg-emerald-50 px-2 py-1 rounded text-xs font-bold">Selesai</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('preview.restocks.show', $o->id_order) }}" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-md hover:bg-indigo-100 transition-colors">Lihat & Terima Barang</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-100">{{ $orders->links() }}</div>
</div>
@endsection
