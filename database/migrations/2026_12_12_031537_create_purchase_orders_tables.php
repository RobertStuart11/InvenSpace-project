<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama
        Schema::dropIfExists('restock_schedules');

        // Tabel Header (Data Pesanan)
        Schema::create('restock_orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->string('sumber_barang');
            $table->string('metode_pengiriman');
            $table->date('tenggat_waktu')->nullable();
            $table->enum('status', ['pending', 'partial', 'completed'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tabel Detail (Barang apa saja yang dipesan)
        Schema::create('restock_order_items', function (Blueprint $table) {
            $table->id('id_item_order');
            $table->foreignId('id_order')->constrained('restock_orders', 'id_order')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('items', 'id_barang')->cascadeOnDelete();
            $table->integer('jumlah_dipesan');
            $table->integer('jumlah_diterima')->nullable();
            $table->enum('kondisi_diterima', ['baik', 'rusak'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restock_order_items');
        Schema::dropIfExists('restock_orders');
        Schema::create('restock_schedules', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_barang')->constrained('items', 'id_barang')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('sumber_barang');
            $table->date('tenggat_waktu')->nullable();
            $table->string('metode_pengiriman')->nullable();
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }
};
