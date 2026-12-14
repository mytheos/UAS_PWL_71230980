<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peralatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat', 32)->unique();
            $table->string('nama_alat');
            $table->string('kategori');
            $table->unsignedInteger('stok');
            $table->enum('kondisi', ['baik', 'rusak_ringan'])->default('baik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peralatan');
    }
};
