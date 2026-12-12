<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restock_schedules', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_barang')->constrained('items', 'id_barang')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('sumber_barang'); // Asal barang
            $table->enum('frekuensi', ['3_hari', 'mingguan', 'bulanan']);
            $table->date('tanggal_mulai');
            $table->date('jadwal_berikutnya')->nullable();
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restock_schedules');
    }
};
