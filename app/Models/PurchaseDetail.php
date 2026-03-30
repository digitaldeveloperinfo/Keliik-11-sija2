<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $table = 'detail_beli_obat';

    protected $fillable = [
        'id_beli',
        'id_obat',
        'harga_beli',
        'margin_jual',
        'jumlah_beli',
        'subtotal'
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'id_beli');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'id_obat');
    }
}
