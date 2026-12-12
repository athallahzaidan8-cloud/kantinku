<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel orders: pesanan mahasiswa ke satu tenant.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->time('jam_ambil');
            $table->enum('metode_bayar', ['tunai', 'qris']);
            $table->enum('status_bayar', ['belum', 'menunggu', 'lunas'])->default('belum');
            $table->integer('total');
            $table->enum('status', ['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
