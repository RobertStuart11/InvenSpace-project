<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RestockOrderController extends Controller
{
    public function index()
    {
        $orders = RestockOrder::with('items.item')->latest()->paginate(10);
        return view('restocks.index', compact('orders'));
    }

    public function create()
    {
        $items = Item::all();
        return view('restocks.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sumber_barang' => 'required|string',
            'metode_pengiriman' => 'required|string',
            'tenggat_waktu' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:items,id_barang',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat Header Order
            $order = RestockOrder::create([
                'sumber_barang' => $request->sumber_barang,
                'metode_pengiriman' => $request->metode_pengiriman,
                'tenggat_waktu' => $request->tenggat_waktu,
                'status' => 'pending'
            ]);

            // 2. Simpan Detail Barang
            foreach ($request->items as $item) {
                RestockOrderItem::create([
                    'id_order' => $order->id_order,
                    'id_barang' => $item['id_barang'],
                    'jumlah_dipesan' => str_replace('.', '', $item['jumlah'])
                ]);
            }
        });

        return redirect()->route('preview.restocks')->with('success', 'Pesanan pengadaan berhasil dibuat!');
    }

    public function show($id)
    {
        $order = RestockOrder::with('items.item')->findOrFail($id);
        return view('restocks.show', compact('order'));
    }

    public function receive(Request $request, $id)
    {
        $order = RestockOrder::with('items')->findOrFail($id);
        if ($order->status !== 'pending') {
            return back()->with('error', 'Gagal! Pesanan ini sudah diproses sebelumnya dan tidak dapat diubah lagi.');
        };

        DB::transaction(function () use ($request, $order) {
            $adaKekurangan = false;

            foreach ($order->items as $orderItem) {
                $qtyReceived = (int) str_replace('.', '', $request->input('jumlah_diterima.'.$orderItem->id_item_order, 0));
                $kondisi = $request->input('kondisi.'.$orderItem->id_item_order, 'baik');

                if ($qtyReceived > 0) {
                    // 1. Update detail order
                    $orderItem->update([
                        'jumlah_diterima' => $qtyReceived,
                        'kondisi_diterima' => $kondisi
                    ]);

                    // 2. Tambah stok barang
                    $item = Item::find($orderItem->id_barang);
                    $item->increment('stok_total', $qtyReceived);

                    // 3. Catat Mutasi
                    StockMutation::create([
                        'id_barang' => $item->id_barang,
                        'id_user' => Auth::id(),
                        'jumlah' => $qtyReceived,
                        'tipe' => 'MASUK',
                        'keterangan' => 'Penerimaan Barang (Kondisi: '.ucfirst($kondisi).') dari: ' . $order->sumber_barang
                    ]);
                }

                // 4. Cek Kekurangan (Partial Delivery)
                if ($qtyReceived < $orderItem->jumlah_dipesan) {
                    $adaKekurangan = true;
                    $kurang = $orderItem->jumlah_dipesan - $qtyReceived;

                    // Buat pesanan BARU otomatis untuk kekurangan
                    $newOrder = RestockOrder::create([
                        'sumber_barang' => $order->sumber_barang . ' (Susulan)',
                        'metode_pengiriman' => $order->metode_pengiriman,
                        'tenggat_waktu' => now()->addDays(3), // Auto schedule 3 hari lagi
                        'status' => 'pending',
                        'catatan' => 'Kekurangan pengiriman dari Order #' . $order->id_order
                    ]);

                    RestockOrderItem::create([
                        'id_order' => $newOrder->id_order,
                        'id_barang' => $orderItem->id_barang,
                        'jumlah_dipesan' => $kurang
                    ]);
                }
            }

            $order->update(['status' => $adaKekurangan ? 'partial' : 'completed']);
        });

        return redirect()->route('preview.restocks')->with('success', 'Barang berhasil diterima! Stok telah diperbarui.');
    }
}
