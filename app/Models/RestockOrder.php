<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestockOrder extends Model
{
    protected $primaryKey = 'id_order';
    protected $fillable = ['sumber_barang', 'metode_pengiriman', 'tenggat_waktu', 'status', 'catatan'];

    public function items(): HasMany
    {
        return $this->hasMany(RestockOrderItem::class, 'id_order', 'id_order');
    }
}
