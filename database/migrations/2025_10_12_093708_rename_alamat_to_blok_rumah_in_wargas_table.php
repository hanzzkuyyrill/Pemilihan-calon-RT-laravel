<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan perubahan kolom.
     */
    public function up(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            $table->renameColumn('alamat', 'blok_rumah');
        });
    }

    /**
     * Kembalikan ke semula jika rollback.
     */
    public function down(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            $table->renameColumn('blok_rumah', 'alamat');
        });
    }
};
