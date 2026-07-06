<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DoctorScheduleController extends Controller
{
        /**
     * ==========================================
     * LIST JADWAL DOKTER
     * ==========================================
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $schedules = DoctorSchedule::with('doctor')

            ->when($search, function ($query) use ($search) {

                $query->whereHas('doctor', function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%");

                });

            })

            ->orderBy('day')

            ->orderBy('start_time')

            ->paginate(10)

            ->withQueryString();

        return view(
            'admin.doctor-schedules.index',
            compact(
                'schedules',
                'search'
            )
        );
    }

        /**
     * ==========================================
     * FORM TAMBAH JADWAL
     * ==========================================
     */
    public function create()
    {
        $doctors = Doctor::orderBy('name')->get();

        return view(
            'admin.doctor-schedules.create',
            compact('doctors')
        );
    }

        /**
     * ==========================================
     * SIMPAN JADWAL DOKTER
     * ==========================================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'doctor_id' => 'required|exists:doctors,id',

            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',

            'start_time' => 'required',

            'end_time' => 'required',

            'slot_duration' => 'required|integer|in:15,20,30,60',

            'is_active' => 'nullable|boolean',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Jam mulai harus lebih kecil dari jam selesai
        |--------------------------------------------------------------------------
        */

        if (
            strtotime($validated['start_time']) >=
            strtotime($validated['end_time'])
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'start_time' =>
                        'Jam mulai harus lebih kecil dari jam selesai.'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Cek jadwal bentrok
        |--------------------------------------------------------------------------
        */

        $conflict = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day', $validated['day'])
            ->where(function ($query) use ($validated) {

                $query

                    ->whereBetween(
                        'start_time',
                        [
                            $validated['start_time'],
                            $validated['end_time']
                        ]
                    )

                    ->orWhereBetween(
                        'end_time',
                        [
                            $validated['start_time'],
                            $validated['end_time']
                        ]
                    )

                    ->orWhere(function ($q) use ($validated) {

                        $q->where(
                                'start_time',
                                '<=',
                                $validated['start_time']
                            )
                          ->where(
                                'end_time',
                                '>=',
                                $validated['end_time']
                            );

                    });

            })
            ->exists();

        if ($conflict) {

            return back()
                ->withInput()
                ->withErrors([
                    'day' =>
                        'Jadwal dokter bertabrakan dengan jadwal yang sudah ada.'
                ]);

        }

        DB::beginTransaction();

        try {

            DoctorSchedule::create([

                'doctor_id' => $validated['doctor_id'],

                'day' => $validated['day'],

                'start_time' => $validated['start_time'],

                'end_time' => $validated['end_time'],

                'slot_duration' => $validated['slot_duration'],

                'is_active' => $request->boolean('is_active'),

            ]);

            DB::commit();

            return redirect()
    ->route('admin.doctor-schedules.index')
    ->with(
        'success',
        'Jadwal dokter berhasil ditambahkan.'
    );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }

        /**
     * ==========================================
     * FORM EDIT JADWAL
     * ==========================================
     */
    public function edit($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'admin.doctor-schedules.edit',
            compact(
                'schedule',
                'doctors'
            )
        );
    }

        /**
     * ==========================================
     * UPDATE JADWAL
     * ==========================================
     */
    public function update(Request $request, $id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        $validated = $request->validate([

            'doctor_id' => 'required|exists:doctors,id',

            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',

            'start_time' => 'required',

            'end_time' => 'required',

            'slot_duration' => 'required|integer|in:15,20,30,60',

            'is_active' => 'nullable|boolean',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Jam mulai harus lebih kecil
        |--------------------------------------------------------------------------
        */

        if (
            strtotime($validated['start_time']) >=
            strtotime($validated['end_time'])
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'start_time' =>
                    'Jam mulai harus lebih kecil dari jam selesai.'
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Cek bentrok jadwal
        |--------------------------------------------------------------------------
        */

        $conflict = DoctorSchedule::where('doctor_id', $validated['doctor_id'])

            ->where('day', $validated['day'])

            ->where('id', '!=', $schedule->id)

            ->where(function ($query) use ($validated) {

                $query

                    ->whereBetween(
                        'start_time',
                        [
                            $validated['start_time'],
                            $validated['end_time']
                        ]
                    )

                    ->orWhereBetween(
                        'end_time',
                        [
                            $validated['start_time'],
                            $validated['end_time']
                        ]
                    )

                    ->orWhere(function ($q) use ($validated) {

                        $q->where(
                                'start_time',
                                '<=',
                                $validated['start_time']
                            )
                          ->where(
                                'end_time',
                                '>=',
                                $validated['end_time']
                            );

                    });

            })

            ->exists();

        if ($conflict) {

            return back()
                ->withInput()
                ->withErrors([
                    'day' =>
                    'Jadwal dokter bertabrakan dengan jadwal lain.'
                ]);

        }

        DB::beginTransaction();

        try {

            $schedule->update([

                'doctor_id' => $validated['doctor_id'],

                'day' => $validated['day'],

                'start_time' => $validated['start_time'],

                'end_time' => $validated['end_time'],

                'slot_duration' => $validated['slot_duration'],

                'is_active' => $request->boolean('is_active'),

            ]);

            DB::commit();

            return redirect()

                ->route('admin.doctor-schedules.index')

                ->with(
                    'success',
                    'Jadwal berhasil diperbarui.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()

                ->withInput()

                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }

        /**
     * ==========================================
     * HAPUS JADWAL
     * ==========================================
     */
    public function destroy($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Hapus Jadwal
            |--------------------------------------------------------------------------
            */

            $schedule->delete();

            DB::commit();

            return redirect()
                ->route('admin.doctor-schedules.index')
                ->with(
                    'success',
                    'Jadwal dokter berhasil dihapus.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('admin.doctor-schedules.index')
                ->with(
                    'error',
                    'Gagal menghapus jadwal dokter.'
                );

        }
    }

}