@extends('layouts.app')

@section('title', 'Data Barang')
@section('subtitle', 'Kelola inventaris sekolah')

@section('actions')
    {{-- Hanya Admin yang bisa menambah pesanan pengadaan --}}
    @if(auth()->user()->role->nama_role === 'admin')
        <a href="{{ route('preview.restocks.create') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            <x-icon name="plus" class="w-4 h-4" /> Tambah Pesanan
        </a>
    @endif
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200">
    <form method="GET" class="px-5 py-4 border-b border-slate-100 flex flex-wrap gap-2">
        <div class="relative flex-1 min-w-[220px]">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ $q }}" placeholder="Cari nama atau kode barang..."
                   class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="text-left font-medium px-5 py-3">Kode</th>
                    <th class="text-left font-medium px-5 py-3">Nama Barang</th>
                    <th class="text-left font-medium px-5 py-3">Kategori</th>
                    <th class="text-right font-medium px-5 py-3">Stok</th>
                    <th class="text-left font-medium px-5 py-3">Kondisi</th>
                    <th class="text-right font-medium px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($items as $item)
                    @php $low = $item->stock <= $item->min_stock; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $item->code }}</td>
                        <td class="px-5 py-3 font-medium text-slate-800">{{ $item->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $item->category }}</td>
                        <td class="px-5 py-3 text-right">
                            <span class="font-mono font-medium {{ $low ? 'text-rose-600' : 'text-slate-800' }}">{{ $item->stock }}</span>
                            <span class="text-slate-400">/ {{ $item->min_stock }} {{ $item->unit }}</span>
                        </td>
                        <td class="px-5 py-3"><x-badge :status="$item->condition" /></td>

                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex gap-1 items-center">
                                @if(auth()->user()->role->nama_role === 'admin')
                                    {{-- Tombol untuk Admin --}}
                                    <a href="{{ route('preview.items.edit', $item->id_barang) }}" class="p-1.5 rounded-md hover:bg-slate-100 text-slate-500" title="Edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                    </a>
                                    <form method="POST" action="{{ route('preview.items.destroy', $item->id_barang) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-md hover:bg-rose-50 text-rose-500" title="Hapus">
                                            <x-icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                @elseif(auth()->user()->role->nama_role === 'guru')
                                    {{-- Tampilan untuk Guru (Hanya Lihat) --}}
                                    <span class="text-[11px] font-medium text-slate-400 italic px-2">Hanya Lihat</span>
                                @else
                                    {{-- Tombol untuk Siswa --}}
                                    @if($item->kondisi === 'baik' && $item->stok_total > 0)
                                        <a href="{{ route('preview.loans.create', ['item_id' => $item->id_barang]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-md text-xs font-medium transition-colors">
                                            <x-icon name="plus" class="w-3.5 h-3.5" /> Pinjam
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Tidak tersedia</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-4">
                                    <x-icon name="box" class="w-8 h-8 text-slate-300" />
                                </div>
                                <h3 class="text-sm font-medium text-slate-800 mb-1">Belum ada data barang</h3>
                                <p class="text-xs text-slate-500 mb-4">Data barang yang tambahkan akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">
        {{ $items->links() }}
    </div>
</div>
@endsection
