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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id(); // PK
            $table->string('nama_supplier'); // Contoh: PT. Biji Nusantara
            $table->string('kontak_person')->nullable(); // Nama orang yang bisa dihubungi
            $table->string('telepon', 20)->nullable(); // Nomor WA/Telepon
            $table->text('alamat')->nullable(); // Alamat supplier
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
