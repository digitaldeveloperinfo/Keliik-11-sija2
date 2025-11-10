<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceSchedule;
use App\Models\Service;
use App\Models\Doctors;
use App\Models\DetailServiceSchedule;
use Illuminate\Support\Facades\Storage;

class ScheduleController extends Controller
{
    public function index()
    {
        $datas = ServiceSchedule::with(['service', 'doctor', 'details'])->get();
        $services = Service::all();
        $doctors = Doctors::all();
        $title = 'Schedules';
        return view('schedules.index', compact('datas', 'title', 'services', 'doctors'));
    }

    // public function create()
    // {
    //     $services = Service::all();
    //     $doctors = Doctors::all();
    //     return view('schedules.create', compact('services', 'doctors'));
    // }


    public function create()
{
    $services = Service::all();
    $doctors = Doctors::all(); // lihat poin 2 di bawah
    $title = 'Schedules';
    return view('schedules.create', compact('services', 'doctors', 'title'));
}

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'id_layanan' => 'required',
    //         'id_dokter' => 'required',
    //         'nama_layanan' => 'required',
    //         'biaya_layanan' => 'required|numeric',
    //         'foto1' => 'image|mimes:jpg,jpeg,png|max:2048',
    //         'foto2' => 'image|mimes:jpg,jpeg,png|max:2048',
    //         'foto3' => 'image|mimes:jpg,jpeg,png|max:2048',
    //         'foto4' => 'image|mimes:jpg,jpeg,png|max:2048',
    //         'foto5' => 'image|mimes:jpg,jpeg,png|max:2048',
    //     ]);

    //     $data = $request->all();

    //     for ($i = 1; $i <= 5; $i++) {
    //         if ($request->hasFile("foto$i")) {
    //             $data["foto$i"] = $request->file("foto$i")->store('service_schedules', 'public');
    //         }
    //     }

    //     $serviceSchedule = ServiceSchedule::create($data);

    //     if ($request->has('hari')) {
    //         foreach ($request->hari as $key => $hari) {
    //             DetailServiceSchedule::create([
    //                 'id_service_schedules' => $serviceSchedule->id,
    //                 'nama_hari' => $hari,
    //                 'waktu_mulai' => $request->waktu_mulai[$key],
    //                 'waktu_selesai' => $request->waktu_selesai[$key],
    //             ]);
    //         }
    //     }

    //     return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    // }



    public function store(Request $request)
{
    $request->validate([
        'nama_layanan' => 'required',
        'biaya_layanan' => 'required|numeric',
        'foto1' => 'image|mimes:jpg,jpeg,png|max:2048',
        'foto2' => 'image|mimes:jpg,jpeg,png|max:2048',
        'foto3' => 'image|mimes:jpg,jpeg,png|max:2048',
        'foto4' => 'image|mimes:jpg,jpeg,png|max:2048',
        'foto5' => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only([
        'id_layanan',
        'id_dokter',
        'nama_layanan',
        'biaya_layanan',
    ]);

    // ✅ Jika user isi Poli baru
    if ($request->filled('poli_baru')) {
        $service = Service::create([
            'poli' => $request->poli_baru,
            'deskripsi' => $request->deskripsi_baru ?? '-' // default "-"
        ]);
        $data['id_layanan'] = $service->id;
    }

    // ✅ Jika user isi Dokter baru
    if ($request->filled('nama_dokter_baru')) {
        $doctor = Doctors::create([
            'nama_dokter' => $request->nama_dokter_baru,
            'spesialis' => $request->spesialis_baru
        ]);
        $data['id_dokter'] = $doctor->id;
    }

    // Upload foto
    for ($i = 1; $i <= 5; $i++) {
        if ($request->hasFile("foto$i")) {
            $data["foto$i"] = $request->file("foto$i")->store('service_schedules', 'public');
        }
    }

    // Simpan schedule
    $serviceSchedule = ServiceSchedule::create($data);

    // Simpan detail jadwal
    if ($request->has('hari')) {
        foreach ($request->hari as $key => $hari) {
            // Validate day value to ensure it's one of the allowed days
            $allowedDays = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
            $validatedDay = in_array(strtolower($hari), $allowedDays) ? strtolower($hari) : 'senin';
            
            DetailServiceSchedule::create([
                'id_service_schedules' => $serviceSchedule->id,
                'nama_hari' => $validatedDay,
                'waktu_mulai' => $request->waktu_mulai[$key],
                'waktu_selesai' => $request->waktu_selesai[$key],
            ]);
        }
    }

    return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
}



    public function edit($id)
    {
        $schedule = ServiceSchedule::with('details')->findOrFail($id);
        $services = Service::all();
        $doctors = Doctors::all();

        return view('schedules.edit', compact('schedule', 'services', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        $schedule = ServiceSchedule::findOrFail($id);

        $request->validate([
            'id_layanan' => 'required',
            'id_doctor' => 'required',
            'nama_layanan' => 'required',
            'biaya_layanan' => 'required|numeric',
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto5' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'id_layanan',
            'id_doctor',
            'nama_layanan',
            'biaya_layanan',
        ]);

        // Handle image uploads
        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("foto$i")) {
                // Delete old image if exists
                if ($schedule->{"foto$i"} && Storage::disk('public')->exists($schedule->{"foto$i"})) {
                    Storage::disk('public')->delete($schedule->{"foto$i"});
                }
                
                // Store new image
                $data["foto$i"] = $request->file("foto$i")->store('service_schedules', 'public');
            }
        }

        $schedule->update($data);

        // Delete existing details
        $schedule->details()->delete();
        
        // Add new details if provided
        if ($request->has('hari')) {
            foreach ($request->hari as $key => $hari) {
                // Validate day value to ensure it's one of the allowed days
                $allowedDays = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
                $validatedDay = in_array(strtolower($hari), $allowedDays) ? strtolower($hari) : 'senin';
                
                DetailServiceSchedule::create([
                    'id_service_schedules' => $schedule->id,
                    'nama_hari' => $validatedDay,
                    'waktu_mulai' => $request->waktu_mulai[$key],
                    'waktu_selesai' => $request->waktu_selesai[$key],
                ]);
            }
        }

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function addSchedule(Request $request, $id)
    {
        $schedule = ServiceSchedule::findOrFail($id);

        $request->validate([
            'hari' => 'required|array',
            'hari.*' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'waktu_mulai' => 'required|array',
            'waktu_mulai.*' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|array',
            'waktu_selesai.*' => 'required|date_format:H:i',
        ]);

        // Create new schedule details
        if ($request->has('hari')) {
            foreach ($request->hari as $key => $hari) {
                if (isset($request->waktu_mulai[$key]) && isset($request->waktu_selesai[$key])) {
                    // Validate that end time is after start time
                    $startTime = strtotime($request->waktu_mulai[$key]);
                    $endTime = strtotime($request->waktu_selesai[$key]);
                    
                    if ($endTime <= $startTime) {
                        return redirect()->back()->withErrors(['waktu_selesai' => 'Waktu selesai harus lebih besar dari waktu mulai'])->withInput();
                    }
                    
                    DetailServiceSchedule::create([
                        'id_service_schedules' => $schedule->id,
                        'nama_hari' => $hari,
                        'waktu_mulai' => $request->waktu_mulai[$key],
                        'waktu_selesai' => $request->waktu_selesai[$key],
                    ]);
                }
            }
        }

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $schedule = ServiceSchedule::findOrFail($id);
        for ($i = 1; $i <= 5; $i++) {
            if ($schedule->{"foto$i"}) {
                Storage::disk('public')->delete($schedule->{"foto$i"});
            }
        }
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
