<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnLoanRequest;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Item;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct(private LoanService $loans)
    {
    }

    public function index(Request $request)
    {
        $statusFilter = $request->get('status');

        // Tab filter di view masih memakai nama status lama; petakan ke status database.
        $aliases = [
            'pending' => 'diajukan',
            'approved' => 'disetujui',
            'returned' => 'dikembalikan',
            'rejected' => 'ditolak',
        ];

        $loans = Loan::with(['siswa', 'loanItems.item'])->latest();

        if ($request->user()->isSiswa()) {
            $loans->where('id_siswa', $request->user()->id_user);
        }

        if ($statusFilter) {
            $loans->where('status', $aliases[$statusFilter] ?? $statusFilter);
        }

        $loans = $loans->paginate(10)->withQueryString();

        return view('loans.index', compact('loans', 'statusFilter'));
    }

    public function create()
    {
        // Tampilkan stok TERSEDIA (bukan stok total) pada form pengajuan.
        // Nilai hanya diubah di memori untuk tampilan, tidak disimpan ke database.
        $items = Item::where('kondisi', 'baik')->get()
            ->each(fn (Item $item) => $item->stok_total = $item->stok_tersedia)
            ->filter(fn (Item $item) => $item->stok_total > 0)
            ->values();

        return view('loans.create', compact('items'));
    }

    public function store(StoreLoanRequest $request)
    {
        $this->loans->ajukan($request->user(), $request->validated());

        return redirect()->route('preview.loans')->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    public function show(Request $request, Loan $loan)
    {
        abort_if($request->user()->isSiswa() && $loan->id_siswa !== $request->user()->id_user, 403);

        $loan->load(['siswa', 'guruValidator', 'loanItems.item']);

        return view('loans.show', compact('loan'));
    }

    public function updateStatus(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'action' => ['required', 'in:setujui,tolak'],
            'catatan_validator' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['action'] === 'setujui') {
            $this->loans->setujui($loan, $request->user(), $data['catatan_validator'] ?? null);
            $pesan = 'Peminjaman disetujui.';
        } else {
            $this->loans->tolak($loan, $request->user(), (string) ($data['catatan_validator'] ?? ''));
            $pesan = 'Peminjaman ditolak.';
        }

        return back()->with('success', $pesan);
    }

    public function handover(Request $request, Loan $loan)
    {
        $this->loans->serahkan($loan, $request->user());

        return back()->with('success', 'Barang diserahkan kepada peminjam.');
    }

    public function receiveReturn(ReturnLoanRequest $request, Loan $loan)
    {
        $this->loans->kembalikan($loan, $request->user(), $request->validated('laporan', []));

        return back()->with('success', 'Pengembalian barang dicatat.');
    }
}
