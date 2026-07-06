<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    /**
     * ============================
     * LIST JADWAL
     * ============================
     */
    public function index()
    {
        $doctor = Auth::user()->doctor;

        $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->orderByRaw("
                FIELD(day,
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu'
            )")
            ->paginate(10);

        return view(
            'doctor.schedules.index',
            compact('schedules')
        );
    }

    /**
     * ============================
     * FORM TAMBAH
     * ============================
     */
    public function create()
    {
        return view('doctor.schedules.create');
    }

    /**
     * ============================
     * SIMPAN
     * ============================
     */
    public function store(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $validated = $request->validate([
            'day'=>'required',
            'start_time'=>'required',
            'end_time'=>'required',
            'slot_duration'=>'required|integer',
            'is_active'=>'nullable'
        ]);

        $validated['doctor_id']=$doctor->id;
        $validated['is_active']=$request->has('is_active');

        DoctorSchedule::create($validated);

        return redirect()
            ->route('doctor.schedules.index')
            ->with('success','Jadwal berhasil ditambahkan.');
    }

    /**
     * ============================
     * FORM EDIT
     * ============================
     */
    public function edit($id)
    {
        $doctor = Auth::user()->doctor;

        $schedule = DoctorSchedule::where(
                'doctor_id',
                $doctor->id
            )
            ->findOrFail($id);

        return view(
            'doctor.schedules.edit',
            compact('schedule')
        );
    }

    /**
     * ============================
     * UPDATE
     * ============================
     */
    public function update(Request $request,$id)
    {
        $doctor = Auth::user()->doctor;

        $schedule = DoctorSchedule::where(
                'doctor_id',
                $doctor->id
            )
            ->findOrFail($id);

        $validated = $request->validate([
            'day'=>'required',
            'start_time'=>'required',
            'end_time'=>'required',
            'slot_duration'=>'required|integer',
            'is_active'=>'nullable'
        ]);

        $validated['is_active']=$request->has('is_active');

        $schedule->update($validated);

        return redirect()
            ->route('doctor.schedules.index')
            ->with('success','Jadwal berhasil diperbarui.');
    }

    /**
     * ============================
     * HAPUS
     * ============================
     */
    public function destroy($id)
    {
        $doctor = Auth::user()->doctor;

        $schedule = DoctorSchedule::where(
                'doctor_id',
                $doctor->id
            )
            ->findOrFail($id);

        $schedule->delete();

        return redirect()
            ->route('doctor.schedules.index')
            ->with('success','Jadwal berhasil dihapus.');
    }
}