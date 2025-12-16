<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calon_r_t_s', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('blok_rumah', 10);
            $table->text('visi');
            $table->text('misi');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_r_t_s');
    }
};
