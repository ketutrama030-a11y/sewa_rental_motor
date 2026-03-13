<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_motor',
        'merk',
        'tahun',
        'plat_nomor',
        'harga_sewa_per_hari',
        'status',
        'foto_motor',
        'deskripsi',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
