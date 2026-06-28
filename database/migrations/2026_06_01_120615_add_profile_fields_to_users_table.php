<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('nim')->nullable()->after('name');

            $table->string('foto')->nullable()->after('email');

            $table->string('jurusan')->nullable();

            $table->integer('semester')->nullable();

            $table->string('angkatan')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'nim',
                'foto',
                'jurusan',
                'semester',
                'angkatan'
            ]);

        });
    }
};