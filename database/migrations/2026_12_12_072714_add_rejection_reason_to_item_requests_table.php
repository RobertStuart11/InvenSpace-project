<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_requests', function (Blueprint $table) {
            $table->id('id_request');
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('items', 'id_barang')->cascadeOnDelete();
            $table->integer('jumlah_diminta');
            $table->text('catatan')->nullable();
            $table->text('alasan_penolakan')->nullable(); // Pastikan ini ada
            $table->enum('status', ['pending', 'disetujui', 'selesai', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_requests');
    }
};
