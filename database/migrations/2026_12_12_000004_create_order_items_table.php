<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel order_items: rincian menu di setiap pesanan.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('menus');
            $table->integer('jumlah');
            $table->integer('subtotal');
            $table->string('catatan', 100)->default('');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
