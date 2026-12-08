<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('jenis')->nullable();
            $table->string('spesifikasi')->nullable();
            $table->string('satuan')->default('PCS');
            $table->string('merk')->nullable();
            $table->string('part_number')->nullable();
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->string('lokasi')->nullable();
            $table->string('rak')->nullable();
            $table->enum('status', ['baik', 'rusak', 'perbaikan'])->default('baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
