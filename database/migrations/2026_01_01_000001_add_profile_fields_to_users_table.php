<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->index();
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->string('department')->nullable();
            $table->string('language', 5)->default('id');
            $table->string('theme', 10)->default('dark');
            $table->timestamp('last_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'avatar',
                'department',
                'language',
                'theme',
                'last_seen_at',
            ]);
        });
    }
};
