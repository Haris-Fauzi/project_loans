<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanLaptop extends Model
{
    //
    protected $fillable = [
        'user_id',
        'laptop_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }
}
