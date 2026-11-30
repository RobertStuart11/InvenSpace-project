<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
           public function index(Request $request)
    {
        $statusFilter = $request->get('status');
        $loans = Loan::with(['siswa', 'loanItems.item'])->latest();

        if (Auth::user()->role->nama_role === 'siswa') {
            $loans = $loans->where('id_siswa', Auth::id());
        }

        if ($statusFilter) {
            $loans = $loans->where('status', $statusFilter);
        }

        $loans = $loans->paginate(10)->withQueryString();

        return view('loans.index', compact('loans', 'statusFilter'));
    }

    public function create()
    {
        $items = Item::where('stok_total', '>', 0)->get();
        return view('loans.create', compact('items'));
    }

        public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'tanggal_ajuan' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_ajuan',
            'tujuan' => 'required|string',
            'items' => 'required|array', // Pastikan ada barang yang dipilih
        ]);

        // 2. Buat data Peminjaman (Loans)
        $loan = Loan::create([
            'id_siswa' => Auth::id(),
            'status' => 'diajukan',
            'tanggal_ajuan' => $validated['tanggal_ajuan'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'tujuan' => $validated['tujuan'],
        ]);

        // 3. Simpan detail barang yang dipinjam (LoanItems)
        $hasItems = false;
        foreach ($validated['items'] as $id_barang => $qty) {
            if ($qty > 0) { // Hanya simpan jika jumlahnya lebih dari 0
                LoanItem::create([
                    'id_peminjaman' => $loan->id_peminjaman,
                    'id_barang' => $id_barang,
                    'jumlah_pinjam' => $qty,
                ]);
                $hasItems = true;
            }
        }

        // 4. Jika ternyata tidak ada barang yang diisi (semua 0), batalkan dan kembalikan
        if (!$hasItems) {
            $loan->delete(); // Hapus data loan yang baru dibuat
            return back()->with('error', 'Gagal! Anda harus memilih minimal 1 barang dengan jumlah lebih dari 0.')->withInput();
        }

        return redirect()->route('preview.loans')->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    public function show($id)
    {
        $loan = Loan::with(['siswa', 'guruValidator', 'loanItems.item'])->findOrFail($id);
        return view('loans.show', compact('loan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $action = $request->input('action');

        if ($action === 'setujui' && $loan->status === 'diajukan') {
            $loan->update([
                'status' => 'disetujui',
                'id_guru_validator' => Auth::id(),
            ]);

            // Potong stok & catat mutasi
            foreach ($loan->loanItems as $li) {
                $item = $li->item;
                $item->decrement('stok_total', $li->jumlah_pinjam);

                StockMutation::create([
                    'id_barang' => $item->id_barang,
                    'id_user' => Auth::id(),
                    'jumlah' => $li->jumlah_pinjam,
                    'tipe' => 'KELUAR',
                    'keterangan' => 'Peminjaman ' . $loan->code
                ]);
            }
        } elseif ($action === 'tolak' && $loan->status === 'diajukan') {
            $loan->update([
                'status' => 'ditolak',
                'id_guru_validator' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }
}
