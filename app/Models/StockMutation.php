<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_barang', 'id_user', 'id_peminjaman', 'jumlah', 'tipe', 'keterangan'])]
class StockMutation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_mutasi';

    protected function type(): Attribute { return Attribute::make(get: fn() => $this->tipe === 'MASUK' ? 'in' : 'out'); }
    protected function qty(): Attribute { return Attribute::make(get: fn() => $this->jumlah); }
    protected function note(): Attribute { return Attribute::make(get: fn() => $this->keterangan); }
    protected function by(): Attribute { return Attribute::make(get: fn() => $this->user?->nama ?? '-'); }
    protected function date(): Attribute { return Attribute::make(get: fn() => $this->created_at->format('Y-m-d H:i')); }

    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'id_barang', 'id_barang'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function loan(): BelongsTo { return $this->belongsTo(Loan::class, 'id_peminjaman', 'id_peminjaman'); }
}
