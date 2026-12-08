<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->date('tanggal')->index();
            $table->foreignId('panacipta_id')->constrained('panaciptas')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->string('no_po')->nullable();
            $table->string('batch_no')->nullable();
            $table->integer('jumlah')->default(0);
            $table->integer('jumlah_ng')->default(0);
            $table->enum('kondisi', ['OK', 'NG'])->default('OK')->index();
            $table->enum('status', ['pending', 'diterima', 'selesai'])->default('pending');
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};
