<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with(['siswa', 'item'])->when(
            Auth::user()->isSiswa(),
            fn ($query) => $query->where('id_siswa', Auth::id())
        )->latest()->get();

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $loans = Loan::where('id_siswa', Auth::id())->latest()->get();
        $items = Item::orderBy('nama_barang')->get();

        return view('complaints.create', compact('loans', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'id_peminjaman' => [
                'nullable',
                Rule::exists('loans', 'id_peminjaman')->where('id_siswa', Auth::id()),
            ],
            'id_barang' => ['nullable', 'integer', 'exists:items,id_barang'],
        ]);

        if (! empty($validated['id_barang']) && ! empty($validated['id_peminjaman'])) {
            $itemIsInLoan = Loan::where('id_peminjaman', $validated['id_peminjaman'])
                ->where('id_siswa', Auth::id())
                ->whereHas('loanItems', fn ($query) => $query->where('id_barang', $validated['id_barang']))
                ->exists();

            if (! $itemIsInLoan) {
                throw ValidationException::withMessages([
                    'id_barang' => 'Barang yang dipilih tidak termasuk dalam peminjaman tersebut.',
                ]);
            }
        }

        Complaint::create([
            'id_siswa' => Auth::id(),
            'id_peminjaman' => !empty($validated['id_peminjaman']) ? $validated['id_peminjaman'] : null,
            'id_barang' => $validated['id_barang'] ?? null,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'prioritas' => $validated['prioritas'],
        ]);

        return redirect()->route('preview.complaints')->with('success', 'Komplain berhasil dikirim!');
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $data = $request->validate([
            'status_komplain' => 'required|in:diproses,selesai,ditolak',
            'tanggapan' => 'nullable|string|max:1000',
        ]);

        // status_komplain dan id_penanggap sengaja tidak fillable, jadi diisi lewat forceFill.
        $complaint->forceFill([
            'status_komplain' => $data['status_komplain'],
            'tanggapan' => $data['tanggapan'] ?? $complaint->tanggapan,
            'id_penanggap' => Auth::id(),
        ])->save();

        return back()->with('success', 'Status komplain berhasil diperbarui!');
    }
}
