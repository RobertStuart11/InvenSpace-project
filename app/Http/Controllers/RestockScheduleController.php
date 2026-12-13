<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RestockSchedule;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class RestockScheduleController extends Controller
{
    public function index()
    {
        $schedules = RestockSchedule::with('item')->latest()->paginate(10);
        return view('restocks.index', compact('schedules'));
    }

    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('restocks.create', compact('items'));
    }

        public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_if(!in_array($user->role->nama_role, ['admin', 'guru']), 403);

        // Bersihkan titik pada input jumlah
        $request->merge(['jumlah' => str_replace('.', '', $request->jumlah)]);

        $validated = $request->validate([
            'id_barang' => 'required|exists:items,id_barang',
            'jumlah' => 'required|integer|min:1',
            'sumber_barang' => 'required|string|max:255',
            'tenggat_waktu' => 'required|date',
            'metode_pengiriman' => 'required|string|max:255',
        ]);

        $validated['status'] = 'aktif';

        RestockSchedule::create($validated);
        return redirect()->route('preview.restocks')->with('success', 'Jadwal pengadaan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_if(!in_array($user->role->nama_role, ['admin', 'guru']), 403);

        $request->merge(['jumlah' => str_replace('.', '', $request->jumlah)]);
        $schedule = RestockSchedule::findOrFail($id);

        $validated = $request->validate([
            'id_barang' => 'required|exists:items,id_barang',
            'jumlah' => 'required|integer|min:1',
            'sumber_barang' => 'required|string|max:255',
            'tenggat_waktu' => 'required|date',
            'metode_pengiriman' => 'required|string|max:255',
            'status' => 'required|in:aktif,selesai',
        ]);

        $schedule->update($validated);
        return redirect()->route('preview.restocks')->with('success', 'Jadwal pengadaan berhasil diperbarui!');
    }

    public function process($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_if(!in_array($user->role->nama_role, ['admin', 'guru']), 403);

        $schedule = RestockSchedule::findOrFail($id);
        $item = $schedule->item;

        // 1. Tambah Stok Barang
        $item->increment('stok_total', $schedule->jumlah);

        // 2. Catat Mutasi Stok Masuk
        StockMutation::create([
            'id_barang' => $item->id_barang,
            'id_user' => Auth::id(),
            'jumlah' => $schedule->jumlah,
            'tipe' => 'MASUK',
            'keterangan' => 'Pengadaan dari: ' . $schedule->sumber_barang . ' (Kurir: ' . $schedule->metode_pengiriman . ')'
        ]);

        // 3. Karena ini bukan jadwal berulang, setelah diproses statusnya jadi 'selesai'
        $schedule->update(['status' => 'selesai']);

        return back()->with('success', 'Barang berhasil ditambahkan ke stok!');
    }

    private function calculateNextDate(string|Carbon $startDate, string $frequency): Carbon
    {
        $nextDate = $startDate instanceof Carbon
            ? $startDate->copy()
            : Carbon::parse($startDate);

        return match ($frequency) {
            '3_hari' => $nextDate->addDays(3),
            'mingguan' => $nextDate->addDays(7),
            'bulanan' => $nextDate->addMonth(),
        };
    }
}
