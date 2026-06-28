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
        Schema::create('tugas', function (Blueprint $table) {

            $table->id();

            // RELASI KE USER (PENTING)
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // DATA TUGAS
            $table->string('nama_matakuliah');

            $table->string('judul_tugas');

            $table->date('deadline');

            $table->text('deskripsi');

            // STATUS TUGAS
            $table->enum('status', [
                'belum selesai',
                'selesai'
            ])->default('belum selesai');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};