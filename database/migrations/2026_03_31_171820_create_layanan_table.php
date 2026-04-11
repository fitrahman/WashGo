<?php
// database/migrations/2024_01_01_000003_create_paket_layanans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paket_layanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe_kendaraan', ['motor', 'mobil', 'keduanya']);
            $table->decimal('harga', 10, 2);
            $table->integer('durasi_menit')->default(30);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_layanans');
    }
};