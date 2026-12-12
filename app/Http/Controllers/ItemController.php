<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $items = Item::query();

        if ($q !== '') {
            $items->where(fn ($query) => $query
                ->where('nama_barang', 'like', "%{$q}%")
                ->orWhere('kode_barang', 'like', "%{$q}%"));
        }

        $items = $items->paginate(10)->withQueryString();

        return view('items.index', compact('items', 'q'));
    }

    public function create()
    {
        $categories = ['Elektronik', 'Lab', 'Aksesoris', 'Furniture', 'Alat Tulis', 'Lainnya'];
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. BERSIHKAN TITIK DARI INPUT STOK
        $request->merge([
            'stok_total' => str_replace('.', '', $request->stok_total),
            'stok_minimum' => str_replace('.', '', $request->stok_minimum),
        ]);

        // 2. VALIDASI
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok_total' => 'required|integer|min:0|max:4294967295',
            'stok_minimum' => 'required|integer|min:0|max:4294967295',
            'satuan' => ['required', 'string', 'max:20'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak', 'hilang'])],
        ]);

        Item::create($validated);
        return redirect()->route('preview.items')->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = ['Elektronik', 'Lab', 'Aksesoris', 'Furniture', 'Alat Tulis', 'Lainnya'];
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        // 1. BERSIHKAN TITIK DARI INPUT STOK
        $request->merge([
            'stok_total' => str_replace('.', '', $request->stok_total),
            'stok_minimum' => str_replace('.', '', $request->stok_minimum),
        ]);

        // 2. VALIDASI
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', Rule::unique('items', 'kode_barang')->ignore($id, 'id_barang')],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok_total' => 'required|integer|min:0|max:4294967295',
            'stok_minimum' => 'required|integer|min:0|max:4294967295',
            'satuan' => ['required', 'string', 'max:20'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak', 'hilang'])],
        ]);

        // 3. UPDATE DENGAN TRANSAKSI DAN LOCK
        DB::transaction(function () use ($id, $validated) {
            $item = Item::whereKey($id)->lockForUpdate()->firstOrFail();
            $jumlahTerpinjam = $item->jumlahTerpinjam();

            if ($validated['stok_total'] < $jumlahTerpinjam) {
                throw ValidationException::withMessages([
                    'stok_total' => "Stok tidak boleh kurang dari {$jumlahTerpinjam} unit yang sedang dipinjam atau disetujui.",
                ]);
            }

            $item->update($validated);
        });

        return redirect()->route('preview.items')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $deleted = DB::transaction(function () use ($id) {
            $item = Item::whereKey($id)->lockForUpdate()->firstOrFail();

            // Cek relasi (pastikan model Item sudah punya relasi complaints())
            if ($item->loanItems()->exists() || $item->stockMutations()->exists() || $item->complaints()->exists()) {
                return false;
            }

            $item->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat peminjaman atau mutasi stok.');
        }

        return redirect()->route('preview.items')->with('success', 'Data barang berhasil dihapus!');
    }
}
