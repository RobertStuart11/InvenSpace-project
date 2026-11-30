<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $items = Item::query();

        if ($q !== '') {
            $items->where('nama_barang', 'like', "%{$q}%")
                  ->orWhere('kode_barang', 'like', "%{$q}%");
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

        // Validasi
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:items,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string',
            'stok_total' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string',
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        // Simpan ke database
        \App\Models\Item::create($validated);

        // Redirect kembali ke tabel dengan pesan sukses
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
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => 'required|unique:items,kode_barang,'.$id.',id_barang',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok_total' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required',
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        $item->update($validated);

        return redirect()->route('preview.items')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Item::findOrFail($id)->delete();
        return redirect()->route('preview.items')->with('success', 'Data barang berhasil dihapus!');
    }
}
