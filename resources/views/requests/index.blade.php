@extends('layouts.app')
@section('title', 'Request Barang')

@section('actions')
    @if(auth()->user()->role->nama_role === 'guru')
        <a href="{{ route('preview.requests.create') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            <x-icon name="plus" class="w-4 h-4" /> Buat Request
        </a>
    @endif
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="text-left font-medium px-5 py-3">Barang & Alasan</th>
                <th class="text-left font-medium px-5 py-3">Jumlah</th>
                @if(auth()->user()->role->nama_role === 'admin')
                    <th class="text-left font-medium px-5 py-3">Diminta Oleh</th>
                @endif
                <th class="text-left font-medium px-5 py-3">Status</th>
                <th class="text-right font-medium px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($requests as $req)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <div class="font-medium text-slate-800">
                            {{ $req->id_barang ? $req->item->nama_barang : $req->nama_barang_baru }}
                            @if(!$req->id_barang)
                                <span class="text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded ml-1 font-bold">BARANG BARU</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1"><b>Alasan:</b> {{ $req->catatan }}</div>
                        @if($req->status === 'ditolak' && $req->alasan_penolakan)
                            <div class="text-xs text-rose-600 mt-1 bg-rose-50 p-1.5 rounded"><b>Ditolak Admin:</b> {{ $req->alasan_penolakan }}</div>
                        @endif
                    </td>
                    <td class="px-5 py-3 font-bold text-indigo-600">{{ number_format($req->jumlah_diminta, 0, ',', '.') }} unit</td>

                    @if(auth()->user()->role->nama_role === 'admin')
                        <td class="px-5 py-3">
                            <div class="font-medium text-slate-800">{{ $req->user->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $req->created_at->format('d M Y') }}</div>
                        </td>
                    @endif

                    <td class="px-5 py-3">
                        @if($req->status === 'pending') <span class="text-amber-600 bg-amber-50 px-2 py-1 rounded text-xs font-bold">Menunggu</span>
                        @elseif($req->status === 'disetujui') <span class="text-emerald-600 bg-emerald-50 px-2 py-1 rounded text-xs font-bold">Disetujui</span>
                        @elseif($req->status === 'selesai') <span class="text-blue-600 bg-blue-50 px-2 py-1 rounded text-xs font-bold">Selesai (PO)</span>
                        @else <span class="text-rose-600 bg-rose-50 px-2 py-1 rounded text-xs font-bold">Ditolak</span>
                        @endif
                    </td>

                    <td class="px-5 py-3 text-right">
                        @if(auth()->user()->role->nama_role === 'admin' && $req->status === 'pending')
                            {{-- Form Setujui --}}
                            <form method="POST" action="{{ route('preview.requests.status', $req->id_request) }}" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="px-3 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-medium rounded hover:bg-emerald-100 mb-1">Setujui</button>
                            </form>

                            {{-- Tombol Tolak (Memicu Modal) --}}
                            <button type="button" onclick="openRejectModal({{ $req->id_request }}, '{{ route('preview.requests.status', $req->id_request) }}')" class="px-3 py-1.5 bg-rose-50 text-rose-700 text-xs font-medium rounded hover:bg-rose-100">Tolak</button>

                        @elseif(auth()->user()->role->nama_role === 'admin' && $req->status === 'disetujui')
                            <a href="{{ route('preview.restocks.create', ['item_id' => $req->id_barang, 'qty' => $req->jumlah_diminta]) }}" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded hover:bg-indigo-700">Buat PO</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada request.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-100">{{ $requests->links() }}</div>
</div>

{{-- ===== MODAL PENOLAKAN REQUEST ===== --}}
<div id="rejectModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative transform transition-transform duration-300 scale-95" id="rejectCard">

        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <x-icon name="exclamation" class="w-5 h-5" />
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Tolak Request</h3>
                <p class="text-xs text-slate-500">Berikan alasan mengapa request ini ditolak.</p>
            </div>
        </div>

        <form id="rejectForm" method="POST" action="">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="ditolak">

            <div class="mb-4">
                <textarea name="alasan_penolakan" rows="4" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-rose-500/30 focus:border-rose-500 outline-none transition-all placeholder:text-slate-400" placeholder="Contoh: Dana BOS bulan ini sudah habis dialokasikan untuk lab."></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition-colors shadow-lg shadow-rose-500/30">Tolak Request</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Fungsi untuk membuka modal dan mengisi ID Request secara dinamis
    function openRejectModal(id, actionUrl) {
        const modal = document.getElementById('rejectModal');
        const card = document.getElementById('rejectCard');
        const form = document.getElementById('rejectForm');

        // Set URL form action sesuai ID request yang diklik
        form.action = actionUrl;

        // Tampilkan Modal dengan animasi
        modal.classList.remove('hidden');
        setTimeout(() => card.classList.remove('scale-95'), 10);
    }

    // Fungsi untuk menutup modal
    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        const card = document.getElementById('rejectCard');

        card.classList.add('scale-95');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }
</script>
@endsection
