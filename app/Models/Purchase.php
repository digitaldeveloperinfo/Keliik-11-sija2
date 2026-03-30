<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $table = 'beli_obat';

    protected $fillable = [
        'tgl_beli',
        'no_invoice',
        'id_distributor',
        'total_bayar'
    ];

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor');
    }

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'id_beli');
    }
}
