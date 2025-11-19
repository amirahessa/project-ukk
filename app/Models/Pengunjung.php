<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengunjung extends Model
{
    use HasFactory;

    protected $table = 'tamu';

    protected $fillable = [
        'nama_pengunjung',
        'kelas',
        'tanggal_kunjungan',
        'keperluan',
    ];
}
