<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Item;
use App\Models\Loan;
use App\Models\StockMutation;

class DashboardController extends Controller
{
    public function index()
    {
        $menunggu = Loan::where('status', 'diajukan')->count();

        $stats = [
            ['label' => 'Total Barang',      'value' => Item::sum('stok_total'), 'delta' => 'Total stok fisik', 'icon' => 'box', 'color' => 'indigo'],
            ['label' => 'Peminjaman Aktif',  'value' => Loan::whereIn('status', ['disetujui', 'dipinjam'])->count(), 'delta' => $menunggu . ' menunggu validasi', 'icon' => 'arrow-right', 'color' => 'amber'],
            ['label' => 'Komplain Terbuka',  'value' => Complaint::whereIn('status_komplain', ['diajukan', 'diproses'])->count(), 'delta' => 'Butuh penanganan', 'icon' => 'exclamation', 'color' => 'rose'],
            ['label' => 'Mutasi Bulan Ini',  'value' => StockMutation::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(), 'delta' => 'Barang masuk/keluar', 'icon' => 'arrows', 'color' => 'emerald'],
        ];

        $recentLoans = Loan::with(['siswa', 'loanItems.item'])->latest()->take(5)->get();
        $lowStock = Item::whereColumn('stok_total', '<=', 'stok_minimum')->take(3)->get();

        return view('dashboard', compact('stats', 'recentLoans', 'lowStock'));
    }
}
