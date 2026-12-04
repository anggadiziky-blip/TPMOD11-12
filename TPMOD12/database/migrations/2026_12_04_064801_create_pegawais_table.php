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
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();                          // ID (auto increment, primary key)
            $table->string('nama', 100);           // nama lengkap pegawai
            $table->string('posisi', 50);          // posisi / jabatan
            $table->unsignedBigInteger('gaji');    // gaji dalam Rupiah (tanpa titik/koma)
            $table->timestamps();                  // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
