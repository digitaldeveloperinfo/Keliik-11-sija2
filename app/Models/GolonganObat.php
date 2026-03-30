<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GolonganObat extends Model
{
    use HasFactory;

    protected $table = 'golongan_obat';

    protected $fillable = ['golongan_obat'];
}
