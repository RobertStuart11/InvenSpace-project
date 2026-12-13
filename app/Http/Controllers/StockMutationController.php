<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockMutationController extends Controller
{
    public function index()
    {
        $mutations = StockMutation::with(['item', 'user'])->latest()->get();
        return view('stock-mutations.index', compact('mutations'));
    }

    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();

        return view('stock-mutations.create', compact('items'));
    }

    public function store(Request $request)
    {
        // 1. BERSIHKAN TITIK DARI INPUT JUMLAH (Karena form pakai type="text")
        $request->merge([
            'jumlah' => str_replace('.', '', $request->jumlah)
        ]);

        // 2. VALIDASI
        $validated = $request->validate([
            'id_barang' => ['required', 'integer', 'exists:items,id_barang'],
            'tipe' => ['required', Rule::in(['MASUK', 'KELUAR'])],
            'jumlah' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        // 3. PROSES TRANSAKSI
        DB::transaction(function () use ($request, $validated) {
            $item = Item::whereKey($validated['id_barang'])->lockForUpdate()->firstOrFail();
            $jumlah = (int) $validated['jumlah'];
            $stokMaksimum = 4294967295;

            if ($validated['tipe'] === 'KELUAR' && $jumlah > $item->stok_tersedia) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tersedia untuk {$item->nama_barang} hanya {$item->stok_tersedia} {$item->satuan}.",
                ]);
            }

            if ($validated['tipe'] === 'MASUK' && $item->stok_total > $stokMaksimum - $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah mutasi melebihi kapasitas stok maksimum.',
                ]);
            }

            $item->increment('stok_total', $validated['tipe'] === 'MASUK' ? $jumlah : -$jumlah);

            StockMutation::create([
                'id_barang' => $item->id_barang,
                'id_user' => $request->user()->id_user,
                'jumlah' => $jumlah,
                'tipe' => $validated['tipe'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('preview.stock-mutations')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
