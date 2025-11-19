<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
      use HasFactory;
    //
    /** @var string */
    protected $table ='data';

    protected $fillable = [
        'kode_buku',
        'Judul_buku',
        'Pengarang',
        'Penerbit',
        'Tahun Terbit',
        'Kategori',
        'Aksi'
    ];
}
