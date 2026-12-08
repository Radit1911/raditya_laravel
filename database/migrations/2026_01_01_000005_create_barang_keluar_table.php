<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->date('tanggal')->index();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->string('tujuan')->nullable();
            $table->string('penerima')->nullable();
            $table->string('no_surat')->nullable();
            $table->string('no_so')->nullable();
            $table->integer('jumlah')->default(0);
            $table->integer('jumlah_ng')->default(0);
            $table->enum('kondisi', ['OK', 'NG'])->default('OK')->index();
            $table->enum('status', ['pending', 'dikirim', 'selesai'])->default('pending');
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar');
    }
};
