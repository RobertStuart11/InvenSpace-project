<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemRequestController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->role->nama_role === 'admin') {
            // Admin melihat semua request dari Guru
            $requests = ItemRequest::with(['user', 'item'])->latest()->paginate(10);
        } else {
            // Guru melihat request miliknya sendiri
            $requests = ItemRequest::with(['user', 'item'])->where('id_user', $user->id_user)->latest()->paginate(10);
        }

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        abort_if(auth()->user()->role->nama_role !== 'guru', 403);
        $items = Item::all();
        return view('requests.create', compact('items'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role->nama_role !== 'guru', 403);

        // 1. Bersihkan titik dari input jumlah (format ribuan)
        $request->merge(['jumlah_diminta' => str_replace('.', '', $request->jumlah_diminta)]);

        // 2. Akali jika Guru memilih "Lainnya (Ketik Barang Baru)"
        // Kita ubah nilai 'baru' menjadi null sebelum divalidasi
        if ($request->id_barang === 'baru') {
            $request->merge(['id_barang' => null]);
        }

        // 3. Validasi (id_barang sekarang boleh null)
        $request->validate([
            'id_barang' => 'nullable|exists:items,id_barang',
            'nama_barang_baru' => 'nullable|string|max:255',
            'jumlah_diminta' => 'required|integer|min:1',
            'catatan' => 'required|string',
        ]);

        // 4. Cek jika dua-duanya kosong
        if (!$request->id_barang && !$request->nama_barang_baru) {
            return back()->withErrors(['id_barang' => 'Pilih barang dari daftar atau ketik nama barang baru.'])->withInput();
        }

        ItemRequest::create([
            'id_user' => Auth::id(),
            'id_barang' => $request->id_barang,
            'nama_barang_baru' => $request->nama_barang_baru,
            'jumlah_diminta' => $request->jumlah_diminta,
            'catatan' => $request->catatan,
            'status' => 'pending'
        ]);

        return redirect()->route('preview.requests')->with('success', 'Request barang berhasil dikirim ke Admin!');
    }


    public function updateStatus(Request $request, $id)
    {
        abort_if(auth()->user()->role->nama_role !== 'admin', 403);

        $itemRequest = ItemRequest::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:pending,disetujui,selesai,ditolak',
            'alasan_penolakan' => 'required_if:status,ditolak|nullable|string|max:1000',
        ]);

        if ($validated['status'] === 'ditolak') {
            $itemRequest->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $validated['alasan_penolakan']
            ]);
        } else {
            $itemRequest->update(['status' => $validated['status']]);
        }

        return back()->with('success', 'Status request berhasil diperbarui!');
    }
}
