<?php
// database/migrations/2024_01_01_000002_create_pesanans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('pelanggan_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('karyawan_id')->nullable()->constrained('users')->onDelete('restrict');
            $table->foreignId('paket_id')->constrained('paket_layanans')->onDelete('restrict');
            $table->enum('status', [
                'pending',
                'dikonfirmasi',
                'dalam_perjalanan',
                'tiba',
                'selesai',
                'dibatalkan',
            ])->default('pending');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('alamat');
            $table->decimal('total_harga', 10, 2);
            $table->enum('tipe', ['on_demand', 'terjadwal'])->default('on_demand');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pelanggan_id', 'status']);
            $table->index(['karyawan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};