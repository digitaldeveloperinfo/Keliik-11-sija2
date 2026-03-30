<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'komposisi',
        'id_bentuk_obat',
        'id_satuan_obat',
        'id_golongan_obat',
        'id_produsen',
        'tgl_kadaluwarsa',
        'harga_jual',
        'stok',
    ];

    public function bentukObat()
    {
        return $this->belongsTo(BentukObat::class, 'id_bentuk_obat');
    }

    public function satuanObat()
    {
        return $this->belongsTo(SatuanObat::class, 'id_satuan_obat');
    }

    public function golonganObat()
    {
        return $this->belongsTo(GolonganObat::class, 'id_golongan_obat');
    }

    public function produsen()
    {
        return $this->belongsTo(Produsen::class, 'id_produsen');
    }
}
