<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grafik', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // contoh: pemasukan / pengeluaran
            $table->decimal('jumlah', 15, 2);
            $table->date('bulan');

            // relasi opsional ke tabel lain
            $table->unsignedBigInteger('pemasukan_id')->nullable();
            $table->unsignedBigInteger('pengeluaran_id')->nullable();

            $table->timestamps();

            // foreign key opsional
            $table->foreign('pemasukan_id')->references('id')->on('pemasukan')->onDelete('cascade');
            $table->foreign('pengeluaran_id')->references('id')->on('pengeluaran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grafik');
    }
};
