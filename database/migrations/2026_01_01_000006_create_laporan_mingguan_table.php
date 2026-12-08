<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_mingguan', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->index();
            $table->unsignedTinyInteger('minggu_ke');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->integer('total_masuk')->default(0);
            $table->integer('total_keluar')->default(0);
            $table->integer('total_ng')->default(0);
            $table->text('ringkasan')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tahun', 'minggu_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_mingguan');
    }
};
