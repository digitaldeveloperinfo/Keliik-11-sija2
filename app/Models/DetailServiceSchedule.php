<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailServiceSchedule extends Model
{
    use HasFactory;

    protected $table = 'detail_service_schedules';

    protected $fillable = [
        'id_service_schedules',
        'nama_hari',
        'waktu_mulai',
        'waktu_selesai',
    ];
    
    public function schedule()
    {
        return $this->belongsTo(ServiceSchedule::class, 'id_service_schedules');
    }
}
