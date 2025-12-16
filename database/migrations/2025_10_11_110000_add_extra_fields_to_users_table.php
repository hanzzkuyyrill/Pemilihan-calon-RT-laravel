<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('blok_rumah')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('no_kk')->nullable();
            $table->string('role')->default('user');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['blok_rumah', 'no_hp', 'no_kk', 'role']);
        });
    }
};
