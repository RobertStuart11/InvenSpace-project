<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemRequest extends Model
{
    protected $primaryKey = 'id_request';

    protected $fillable = [
        'id_user',
        'id_barang',
        'nama_barang_baru',
        'jumlah_diminta',
        'catatan',
        'alasan_penolakan',
        'status'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_barang', 'id_barang');
    }
}
