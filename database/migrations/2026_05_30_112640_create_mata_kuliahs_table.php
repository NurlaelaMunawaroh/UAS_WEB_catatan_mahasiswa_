<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliahs', function (Blueprint $table) {

            $table->id();

            // RELASI USER (WAJIB)
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // DATA MATA KULIAH
            $table->string('nama_matakuliah');
            $table->integer('sks');
            $table->string('nama_dosen');
            $table->string('hari');
            $table->string('jam');
            $table->string('ruang_kelas');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliahs');
    }
};