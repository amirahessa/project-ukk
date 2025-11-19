<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kritik extends Model
{
        use HasFactory;

    protected $table = 'saran';

    protected $fillable = [
        'nama',
        'kelas',
        'tanggal',
        'kategori',
        'kritik_saran'
    ];
}
