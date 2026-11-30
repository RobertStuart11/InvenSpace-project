<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Complaint;
use App\Models\StockMutation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Total Barang',      'value' => Item::sum('stok_total'), 'delta' => 'Total stok fisik',      'icon' => 'box',         'color' => 'indigo'],
            ['label' => 'Peminjaman Aktif',  'value' => Loan::whereIn('status', ['diajukan', 'disetujui'])->count(), 'delta' => 'Menunggu/Disetujui', 'icon' => 'arrow-right', 'color' => 'amber'],
            ['label' => 'Komplain Terbuka',  'value' => Complaint::where('status_komplain', 'diajukan')->count(), 'delta' => 'Butuh penanganan',      'icon' => 'exclamation', 'color' => 'rose'],
            ['label' => 'Mutasi Bulan Ini',  'value' => StockMutation::whereMonth('created_at', now()->month)->count(), 'delta' => 'Barang masuk/keluar', 'icon' => 'arrows',      'color' => 'emerald'],
        ];

        $recentLoans = Loan::with(['siswa', 'loanItems.item'])->latest()->take(5)->get();
        $lowStock = Item::whereColumn('stok_total', '<=', 'stok_minimum')->take(3)->get();

        return view('dashboard', compact('stats', 'recentLoans', 'lowStock'));
    }
}
