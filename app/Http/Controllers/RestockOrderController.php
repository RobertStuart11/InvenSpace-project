<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        $prefillItemId = request()->query('item_id');
        $prefillQuantity = request()->query('qty');

        $prefillItemId = filter_var($prefillItemId, FILTER_VALIDATE_INT);
        if ($prefillItemId === false || ! Item::whereKey($prefillItemId)->exists()) {
            $prefillItemId = null;
        }

        $prefillQuantity = filter_var($prefillQuantity, FILTER_VALIDATE_INT);
        if ($prefillQuantity === false || $prefillQuantity < 1) {
            $prefillQuantity = null;
        }

        return view('restocks.create', compact('items', 'prefillItemId', 'prefillQuantity'));
    }

    public function store(Request $request)
    {
        $items = $request->input('items');
        if (is_array($items)) {
            foreach ($items as $index => $line) {
                if (is_array($line) && isset($line['jumlah']) && is_scalar($line['jumlah'])) {
                    $items[$index]['jumlah'] = str_replace('.', '', (string) $line['jumlah']);
                }
            }

            $request->merge(['items' => $items]);
        }

        $validated = $request->validate([
            'sumber_barang' => 'required|string',
            'metode_pengiriman' => 'required|string',
            'tenggat_waktu' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:items,id_barang',
            'items.*.jumlah' => 'required|integer|min:1|max:2147483647',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Buat Header Order
            $order = RestockOrder::create([
                'sumber_barang' => $validated['sumber_barang'],
                'metode_pengiriman' => $validated['metode_pengiriman'],
                'tenggat_waktu' => $validated['tenggat_waktu'],
                'status' => 'pending'
            ]);

            // 2. Simpan Detail Barang
            foreach ($validated['items'] as $item) {
                RestockOrderItem::create([
                    'id_order' => $order->id_order,
                    'id_barang' => $item['id_barang'],
                    'jumlah_dipesan' => $item['jumlah']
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

        $received = $request->input('jumlah_diterima');
        if (is_array($received)) {
            foreach ($received as $id => $quantity) {
                if (is_scalar($quantity)) {
                    $received[$id] = str_replace('.', '', (string) $quantity);
                }
            }

            $request->merge(['jumlah_diterima' => $received]);
        }

        $rules = [];
        foreach ($order->items as $orderItem) {
            $rules['jumlah_diterima.'.$orderItem->id_item_order] = [
                'required',
                'integer',
                'min:0',
                'max:'.$orderItem->jumlah_dipesan,
            ];
            $rules['kondisi.'.$orderItem->id_item_order] = 'required|in:baik,rusak';
        }
        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $order) {
            $order = RestockOrder::whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah diproses sebelumnya.',
                ]);
            }

            $order->load('items');
            $adaKekurangan = false;

            foreach ($order->items as $orderItem) {
                $qtyReceived = (int) $validated['jumlah_diterima'][$orderItem->id_item_order];
                $kondisi = $validated['kondisi'][$orderItem->id_item_order];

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
