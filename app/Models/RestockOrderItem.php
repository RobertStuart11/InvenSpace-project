<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestockOrderItem extends Model
{
    protected $primaryKey = 'id_item_order';
    protected $fillable = ['id_order', 'id_barang', 'jumlah_dipesan', 'jumlah_diterima', 'kondisi_diterima'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(RestockOrder::class, 'id_order', 'id_order');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_barang', 'id_barang');
    }
}
