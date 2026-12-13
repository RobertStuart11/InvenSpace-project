@extends('layouts.app')
@section('title', 'Penerimaan Barang #' . $order->id_order)

@section('content')
<div class="max-w-4xl space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-lg font-bold text-slate-800 mb-2">Detail Pesanan #{{ $order->id_order }}</h2>
        <p class="text-sm text-slate-600">Sumber: <b>{{ $order->sumber_barang }}</b> | Kurir: <b>{{ $order->metode_pengiriman }}</b></p>
        @if($order->catatan)
            <div class="mt-2 text-xs text-orange-600 bg-orange-50 p-2 rounded">{{ $order->catatan }}</div>
        @endif
    </div>

    <form method="POST" action="{{ route('preview.restocks.receive', $order->id_order) }}">
        @csrf
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="text-left px-4 py-3">Barang</th>
                        <th class="text-center px-4 py-3">Dipesan</th>
                        <th class="text-center px-4 py-3">Diterima (Isi Jumlah)</th>
                        <th class="text-center px-4 py-3">Kondisi</th>
                    </tr>
                </thead>
                                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $item->item->nama_barang }}</td>
                            <td class="px-4 py-3 text-center font-bold">{{ $item->jumlah_dipesan }}</td>
                            <td class="px-4 py-3 text-center">
                                {{-- Jika sudah selesai, tampilkan teks jumlah_diterima. Jika belum, tampilkan input --}}
                                @if($order->status !== 'pending')
                                    <span class="font-bold text-slate-800">{{ $item->jumlah_diterima }}</span>
                                @else
                                    <input type="text" name="jumlah_diterima[{{ $item->id_item_order }}]" oninput="formatRibuan(this)" value="{{ $item->jumlah_dipesan }}" class="w-24 text-center px-2 py-1 border border-slate-200 rounded text-sm focus:ring-2 focus:ring-indigo-500/30 outline-none">
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($order->status !== 'pending')
                                    <span class="capitalize font-medium {{ $item->kondisi_diterima === 'baik' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $item->kondisi_diterima }}</span>
                                @else
                                    <select name="kondisi[{{ $item->id_item_order }}]" class="px-2 py-1 border border-slate-200 rounded text-sm bg-white focus:ring-2 focus:ring-indigo-500/30 outline-none">
                                        <option value="baik">Baik</option>
                                        <option value="rusak">Rusak</option>
                                    </select>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

               @if($order->status === 'pending')
            <div class="flex justify-end mt-4">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700">Konfirmasi Penerimaan Barang</button>
            </div>
        @else
            <div class="flex justify-end mt-4">
                <div class="px-5 py-2.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium text-sm flex items-center gap-2">
                    <x-icon name="check" class="w-4 h-4" /> Barang sudah diterima
                </div>
            </div>
        @endif
    </form>
</div>

<script>
    function formatRibuan(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        input.value = value !== '' ? new Intl.NumberFormat('id-ID').format(value) : '';
    }
</script>
@endsection
