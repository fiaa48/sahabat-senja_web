<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grafik extends Model
{
    //
    
    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }

    public function pengeluaran()
    {
        return $this->belongsTo(Pengeluaran::class);
    }

}