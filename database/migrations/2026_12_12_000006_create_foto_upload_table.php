<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel foto_upload: foto menu yang diunggah penjual disimpan di database,
     * supaya tidak hilang saat server hosting dimulai ulang.
     */
    public function up(): void
    {
        Schema::create('foto_upload', function (Blueprint $table) {
            $table->string('nama', 100)->primary();
            $table->string('tipe', 30);
            $table->binary('data');
        });

        // BLOB biasa hanya muat 64 KB, jadi diubah ke MEDIUMBLOB (maks. 16 MB)
        DB::statement('ALTER TABLE foto_upload MODIFY data MEDIUMBLOB NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_upload');
    }
};
