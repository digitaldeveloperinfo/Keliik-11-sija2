<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BentukObat extends Model
{
    use HasFactory;

    protected $table = 'bentuk_obat';

    protected $fillable = ['bentuk_obat'];
}
