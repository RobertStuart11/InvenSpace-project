<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_siswa', 'id_peminjaman', 'id_barang', 'judul', 'isi', 'prioritas'])]
class Complaint extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_komplain';

    protected function code(): Attribute { return Attribute::make(get: fn() => 'C-' . str_pad($this->id_komplain, 3, '0', STR_PAD_LEFT)); }
    protected function title(): Attribute { return Attribute::make(get: fn() => $this->judul); }
    protected function description(): Attribute { return Attribute::make(get: fn() => $this->isi); }
    protected function reporter(): Attribute { return Attribute::make(get: fn() => $this->siswa?->nama ?? '-'); }
    protected function kelas(): Attribute { return Attribute::make(get: fn() => $this->siswa?->kelas ?? '-'); }
    protected function priority(): Attribute { return Attribute::make(get: fn() => $this->prioritas); }
    protected function status(): Attribute { return Attribute::make(get: fn() => $this->status_komplain); }
    protected function date(): Attribute { return Attribute::make(get: fn() => $this->created_at->format('Y-m-d')); }

    public function siswa(): BelongsTo { return $this->belongsTo(User::class, 'id_siswa', 'id_user'); }
    public function loan(): BelongsTo { return $this->belongsTo(Loan::class, 'id_peminjaman', 'id_peminjaman'); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class, 'id_barang', 'id_barang'); }
    public function penanggap(): BelongsTo { return $this->belongsTo(User::class, 'id_penanggap', 'id_user'); }
}
