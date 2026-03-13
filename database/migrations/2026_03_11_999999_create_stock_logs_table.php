<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_logs', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel items (Bahan Baku)
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');

            // Tipe transaksi hanya boleh dua ini
            $table->enum('tipe_transaksi', ['Masuk', 'Keluar']);

            // Jumlah barang yang masuk/keluar
            $table->decimal('jumlah', 10, 2);

            // Catatan (misal: "Barang rusak", "Restock mingguan")
            $table->string('keterangan')->nullable();

            // Tanggal pencatatan
            $table->date('tanggal_transaksi');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_logs');
    }
};
