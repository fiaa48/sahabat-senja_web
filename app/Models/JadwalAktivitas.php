<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalAktivitas extends Model
{
    use HasFactory;

    protected $table = 'jadwal_aktivitas';

    protected $fillable = [
        'waktu',
        'judul',
        'deskripsi',
        'lokasi',
        'peserta',
        'completed',
        'tanggal',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'tanggal' => 'date',
    ];
}
