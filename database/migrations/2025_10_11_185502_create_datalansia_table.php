<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        // Kalau tabel belum ada, buat baru:
        Schema::create('datalansia', function (Blueprint $table) {
            $table->id();
            $table->string('no_kamar_lansia')->nullable();
            $table->string('nama_lansia', 100);
            $table->integer('umur_lansia')->check('umur_lansia >= 40 AND umur_lansia <= 160')->nullable();
            $table->string('tempat_lahir_lansia', 255)->nullable();
            $table->date('tanggal_lahir_lansia')->nullable();
            $table->string('jenis_kelamin_lansia', 50)->nullable();
            $table->string('gol_darah_lansia', 5)->nullable();
            $table->string('riwayat_penyakit_lansia', 255)->nullable();
            $table->string('alergi_lansia', 255)->nullable();
            $table->string('obat_rutin_lansia', 255)->nullable();
            $table->integer('umur_lansia')->check('umur_lansia >= 40 AND umur_lansia <= 160');
            $table->string('tempat_lahir_lansia')->nullable();
            $table->date('tanggal_lahir_lansia')->nullable();
            $table->enum('jenis_kelamin_lansia', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('gol_darah_lansia')->nullable();
            $table->string('riwayat_penyakit_lansia', 255)->nullable();
            $table->text('alergi_lansia')->nullable();
            $table->text('obat_rutin_lansia')->nullable();
            $table->string('status_lansia')->nullable();
            $table->string('nama_anak', 100);
            $table->string('no_hp_anak', 15);
            $table->string('email_anak', 100);
            $table->string('alamat_lengkap', 255);
            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('datalansia');
    }
};
