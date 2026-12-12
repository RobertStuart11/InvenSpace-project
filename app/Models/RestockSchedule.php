<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_barang', 'jumlah', 'sumber_barang', 'frekuensi', 'tanggal_mulai', 'jadwal_berikutnya', 'status'])]
class RestockSchedule extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_jadwal';

    protected function casts(): array
    {
        return [
            'tenggat_waktu' => 'date',
            'jumlah' => 'integer',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_barang', 'id_barang');
    }
}
