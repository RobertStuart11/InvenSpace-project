<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_siswa', 'id_guru_validator', 'status', 'tanggal_ajuan', 'tanggal_kembali_rencana', 'tanggal_kembali_aktual', 'tujuan'])]
class Loan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_peminjaman';

    protected function casts(): array
    {
        return [
            'tanggal_ajuan' => 'date',
            'tanggal_kembali_rencana' => 'date',
            'tanggal_kembali_aktual' => 'date',
        ];
    }

    // --- ACCESSORS (Jembatan ke View) ---
    protected function code(): Attribute { return Attribute::make(get: fn() => 'L-' . str_pad($this->id_peminjaman, 4, '0', STR_PAD_LEFT)); }
    protected function borrower(): Attribute { return Attribute::make(get: fn() => $this->siswa?->nama ?? '-'); }
    protected function kelas(): Attribute { return Attribute::make(get: fn() => $this->siswa?->kelas ?? '-'); }
    protected function guru(): Attribute { return Attribute::make(get: fn() => $this->guruValidator?->nama); }
    protected function startDate(): Attribute { return Attribute::make(get: fn() => $this->tanggal_ajuan?->format('Y-m-d')); }
    protected function endDate(): Attribute { return Attribute::make(get: fn() => $this->tanggal_kembali_rencana?->format('Y-m-d')); }
    protected function purpose(): Attribute { return Attribute::make(get: fn() => $this->tujuan); }
    protected function items(): Attribute {
        return Attribute::make(get: fn() => $this->loanItems->map(fn($li) => $li->item?->nama_barang . ' (' . $li->jumlah_pinjam . 'x)')->join(', '));
    }

    // --- RELASI ---
    public function siswa(): BelongsTo { return $this->belongsTo(User::class, 'id_siswa', 'id_user'); }
    public function guruValidator(): BelongsTo { return $this->belongsTo(User::class, 'id_guru_validator', 'id_user'); }
    public function loanItems(): HasMany { return $this->hasMany(LoanItem::class, 'id_peminjaman', 'id_peminjaman'); }
    public function complaints(): HasMany { return $this->hasMany(Complaint::class, 'id_peminjaman', 'id_peminjaman'); }
}
