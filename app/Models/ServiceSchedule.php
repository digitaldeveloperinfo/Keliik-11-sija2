<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSchedule extends Model
{

    protected $fillable = [
        'id_layanan',
        'id_dokter',
        'nama_layanan',
        'biaya_layanan',
        'foto1',
        'foto2',
        'foto3',
        'foto4',
        'foto5',
    ];
    public function service()
{
    return $this->belongsTo(Service::class, 'id_layanan');
}

public function doctor()
{
    return $this->belongsTo(Doctors::class, 'id_dokter');
}

public function details()
{
    return $this->hasMany(DetailServiceSchedule::class, 'id_service_schedules');
}

}
    