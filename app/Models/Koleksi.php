<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koleksi extends Model
{
      use HasFactory;

    protected $table = 'tamu';

    protected $fillable = [
        'kode_koleksi',
        'judul_koleksi',
        'jenis_koleksi',
        'pengarang',
        'kondisi'
    ];

}
