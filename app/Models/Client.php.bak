<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Client extends Model
{
    // Nama tabel (opsional kalau pakai default penamaan jamak Laravel)
    protected $table = 'clients';

    // Kolom-kolom yang bisa diisi secara massal
    protected $fillable = [
        'nama_lengkap',
        'no_hp',
        'alamat',
        'jk',
        'tgl_lahir',
        'foto',
        'email',
        'password',
    ];

    // Hash password secara otomatis sebelum disimpan
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    // Format tanggal lahir ke Y-m-d jika dibutuhkan
    protected $casts = [
        'tgl_lahir' => 'date',
    ];
}
