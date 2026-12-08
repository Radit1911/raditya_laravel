<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('system');
            $table->string('title');
            $table->text('message');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete()->index();
            $table->foreignId('barang_masuk_id')->nullable()->constrained('barang_masuk')->nullOnDelete();
            $table->foreignId('barang_keluar_id')->nullable()->constrained('barang_keluar')->nullOnDelete();
            $table->string('severity')->default('info')->index();
            $table->string('url')->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
