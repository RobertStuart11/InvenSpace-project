<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('siswa')->latest()->get();

        if (Auth::user()->role->nama_role === 'siswa') {
            $complaints = $complaints->where('id_siswa', Auth::id());
        }

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $loans = Loan::where('id_siswa', Auth::id())->latest()->get();
        return view('complaints.create', compact('loans'));
    }
    
    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'id_peminjaman' => 'nullable|exists:loans,id_peminjaman',
        ]);

        // 2. Simpan ke database
        \App\Models\Complaint::create([
            'id_siswa' => Auth::id(),
            // INI KUNCINYA: Jika kosong, ubah jadi NULL agar tidak error database
            'id_peminjaman' => !empty($validated['id_peminjaman']) ? $validated['id_peminjaman'] : null,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'prioritas' => $validated['prioritas'],
            'status_komplain' => 'diajukan',
        ]);

        return redirect()->route('preview.complaints')->with('success', 'Komplain berhasil dikirim!');
    }
        public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $request->validate(['status_komplain' => 'required|in:diproses,selesai,ditolak']);

        $complaint->update(['status_komplain' => $request->status_komplain]);
        return back()->with('success', 'Status komplain berhasil diperbarui!');
    }
}
