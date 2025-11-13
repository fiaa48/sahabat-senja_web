<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pemasukan extends Model
{
    //
    use HasFactory;

    // Nama tabel (kalau tidak sesuai konvensi jamak)
    protected $table = 'pemasukan';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'tanggal',
        'sumber',
        'jumlah',
    ];
}