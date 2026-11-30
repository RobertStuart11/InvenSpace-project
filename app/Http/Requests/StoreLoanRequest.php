<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Form saat ini mengirim items[id_barang]=jumlah dan tanggal_ajuan (sebagai tanggal mulai).
     * Nama baru juga diterima: jumlah[id_barang] dan tanggal_pinjam.
     */
    protected function prepareForValidation(): void
    {
        $jumlah = $this->input('jumlah', $this->input('items', []));

        $items = collect(is_array($jumlah) ? $jumlah : [])
            ->filter(fn ($qty) => is_numeric($qty) && (int) $qty > 0)
            ->map(fn ($qty, $id) => ['id_barang' => (int) $id, 'jumlah_pinjam' => (int) $qty])
            ->values()
            ->all();

        $this->merge([
            'items' => $items,
            'tanggal_pinjam' => $this->input('tanggal_pinjam', $this->input('tanggal_ajuan')),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'tujuan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_barang' => ['required', 'integer', 'exists:items,id_barang'],
            'items.*.jumlah_pinjam' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Pilih minimal satu barang.',
            'items.min' => 'Pilih minimal satu barang.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_kembali_rencana.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}
