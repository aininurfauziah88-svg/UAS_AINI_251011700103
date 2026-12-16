<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aplikasi extends Model
{
    protected $table = 'aplikasis';

    protected $fillable = [
        'id_aplikasi',
        'gambar',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
    ];
}
