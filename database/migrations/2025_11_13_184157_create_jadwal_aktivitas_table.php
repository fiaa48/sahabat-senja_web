<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('waktu', 50);
            $table->string('judul', 100);
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->string('peserta', 100)->nullable();
            $table->boolean('completed')->default(false);
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_aktivitas');
    }
};
