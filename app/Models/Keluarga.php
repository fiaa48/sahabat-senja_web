<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    use HasFactory;

    protected $table = 'keluarga';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_keluarga',
        'email',
        'password',
        'no_hp',
        'alamat',
    ];

    public function datalansia()
    {
        return $this->hasMany(Datalansia::class, 'nama_anak', 'nama_keluarga');
    }
}
