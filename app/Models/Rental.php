<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Motor;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'motor_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'total_harga',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }
}
