<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    protected $fillable = [
        'nama',
        'nik',
        'tgl_lahir',
        'umur',
        'latitude',
        'longitude',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'desa',
         'status'
    ];
}