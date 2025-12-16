<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel warga (user)
            $table->unsignedBigInteger('user_id');

            // Relasi ke tabel calon RT
            $table->unsignedBigInteger('kandidat_id');

            // Bisa ditambahkan status jika perlu
            // $table->enum('status', ['valid', 'invalid'])->default('valid');

            $table->timestamps();

            // Foreign key (opsional, tapi aman)
            $table->foreign('user_id')->references('id')->on('wargas')->onDelete('cascade');
            $table->foreign('kandidat_id')->references('id')->on('calon_r_t_s')->onDelete('cascade');

            // Satu warga hanya boleh vote 1 kali
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
