<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laptop extends Model
{
    protected $fillable = [
        'kode_laptop',
        'merk',
        'tipe',
        'spesifikasi',
        'kondisi',
        'status',
    ];

    //
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

}
