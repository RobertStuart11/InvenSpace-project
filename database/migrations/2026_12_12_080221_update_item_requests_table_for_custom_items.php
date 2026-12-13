<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_requests', function (Blueprint $table) {
            // Ubah id_barang jadi boleh kosong (nullable)
            $table->foreignId('id_barang')->nullable()->change();
            // Tambah kolom untuk barang yang belum ada di database
            $table->string('nama_barang_baru')->nullable()->after('id_barang');
        });
    }

    public function down(): void
    {
        Schema::table('item_requests', function (Blueprint $table) {
            $table->foreignId('id_barang')->nullable(false)->change();
            $table->dropColumn('nama_barang_baru');
        });
    }
};
