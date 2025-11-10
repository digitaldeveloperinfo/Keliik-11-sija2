<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctors;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class LaporanController extends Controller
{
    public function lap_service_schedule_index()
    {
        return view('Laporan.service_schedule', [
            'title' => 'Laporan Service Schedule',
            'dokter' => Doctors::all(),
            'datas' => DB::table('service_schedules')->get()
        ]);
    }

    public function lap_service_schedule($pilihan){
        $pilih = explode("-", $pilihan);

        if($pilih[1] == 'all'){
            $service_schedules = DB::table('service_schedules as ss')
                ->leftJoin('doctors as d', 'ss.id_dokter', '=', 'd.id')
                ->leftJoin('services as s', 'ss.id_layanan', '=', 's.id')
                ->leftJoin('detail_service_schedules as dss', 'ss.id', '=', 'dss.id_service_schedules')
                ->select(
                    'ss.id',
                    's.poli as nama_layanan',
                    'd.nama_dokter',
                    'd.foto as foto_dokter',
                    'dss.nama_hari as hari',
                    'dss.waktu_mulai',
                    'dss.waktu_selesai',
                    'ss.id_dokter',
                    'ss.id_layanan',
                    'ss.biaya_layanan',
                    'ss.foto1',
                    'ss.foto2',
                    'ss.foto3',
                    'ss.foto4',
                    'ss.foto5',
                    'ss.created_at',
                    'ss.updated_at',
                    'ss.id as id_service_schedule',
                    'ss.id_dokter as doctor_id',
                    'ss.id_layanan as service_id',
                    DB::raw('1 as is_active')
                )
                ->orderBy('ss.id')
                ->get();
            $pdf = PDF::loadView('Laporan.service_schedule_pdf', [
                'title' => 'Laporan Service Schedule',
                'datas' => $service_schedules
            ]);
        }else{
            $service_schedules = DB::table('service_schedules as ss')
                ->leftJoin('doctors as d', 'ss.id_dokter', '=', 'd.id')
                ->leftJoin('services as s', 'ss.id_layanan', '=', 's.id')
                ->leftJoin('detail_service_schedules as dss', 'ss.id', '=', 'dss.id_service_schedules')
                ->select(
                    'ss.id',
                    's.poli as nama_layanan',
                    'd.nama_dokter',
                    'dss.nama_hari as hari',
                    'dss.waktu_mulai',
                    'dss.waktu_selesai',
                    'ss.id_dokter',
                    'ss.id_layanan',
                    'ss.biaya_layanan',
                    'ss.created_at',
                    'ss.updated_at',
                    'ss.id as id_service_schedule',
                    'ss.id_dokter as doctor_id',
                    'ss.id_layanan as service_id',
                    DB::raw('1 as is_active')
                )
                ->where('ss.id_dokter', $pilih[1])
                ->orderBy('ss.id')
                ->get();
            $dokter = DB::table('doctors')->where('id', $pilih[1])->first();
            $pdf = PDF::loadView('Laporan.service_schedule_pdf', [
                'title' => 'Laporan Service Schedule',
                'datas' => $service_schedules,
                'dokter' => $dokter
            ]);
        }
        $pdf->setPaper('A4', 'landscape');
        if($pilih[0] == 'preview'){
            return $pdf->stream('laporan-service-schedule.pdf');
    }else{
            return $pdf->download('laporan-service-schedule.pdf');
        }
    }
}
