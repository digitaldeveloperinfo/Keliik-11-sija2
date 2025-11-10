<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctors extends Model
{
    use HasFactory;

    protected $table = 'doctors'; // lowercase sesuai nama tabel di database

    protected $fillable = [
        'nama_dokter',
        'gelar_depan',
        'gelar_belakang',
        'spesialis',
        'jk',
        'alamat',
        'telepon',
        'agama',
        'foto',
    ];
}
