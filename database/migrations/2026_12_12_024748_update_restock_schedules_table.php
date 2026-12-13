<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restock_schedules', function (Blueprint $table) {
            // Hapus kolom frekuensi dan tanggal mulai
            $table->dropColumn(['frekuensi', 'tanggal_mulai']);

            // Tambahkan kolom tenggat waktu dan metode pengiriman
            $table->date('tenggat_waktu')->nullable()->after('sumber_barang');
            $table->string('metode_pengiriman')->nullable()->after('tenggat_waktu');

            // Ubah status default agar tidak error saat process
            $table->enum('status', ['aktif', 'selesai'])->default('aktif')->change();
        });
    }

    public function down(): void
    {
        Schema::table('restock_schedules', function (Blueprint $table) {
            $table->dropColumn(['tenggat_waktu', 'metode_pengiriman']);
            $table->enum('frekuensi', ['3_hari', 'mingguan', 'bulanan'])->default('bulanan');
            $table->date('tanggal_mulai')->nullable();
        });
    }
};
