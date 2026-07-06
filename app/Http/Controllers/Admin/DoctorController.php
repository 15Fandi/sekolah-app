<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use App\Models\DoctorSchedule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class DoctorController extends Controller
{
    /**
     * ==========================================================
     * DAFTAR DOKTER
     * ==========================================================
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $doctors = Doctor::with('user')
    ->when($search, function ($query) use ($search) {

        $query->where('name', 'like', "%{$search}%")
              ->orWhere('specialization', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%");

    })
    ->latest()
    ->paginate(10)
    ->withQueryString();

        return view(
            'admin.doctors.index',
            compact(
                'doctors',
                'search'
            )
        );
    }

    /**
     * ==========================================================
     * FORM TAMBAH DOKTER
     * ==========================================================
     */
    public function create()
    {
        return view('admin.doctors.create');
    }

        /**
     * ==========================================================
     * SIMPAN DOKTER
     * ==========================================================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|max:255',

            'specialization' => 'required|max:255',

            'category' => 'required|max:100',

            'experience' => 'nullable|max:255',

            'description' => 'nullable',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        DB::beginTransaction();

        try {

            if ($request->hasFile('image')) {

                $validated['image'] = $request
                    ->file('image')
                    ->store('doctors', 'public');
            }

            Doctor::create($validated);

            DB::commit();

            return redirect()
                ->route('admin.doctors.index')
                ->with('success', 'Dokter berhasil ditambahkan.');

        } catch (\Exception $e) {

            DB::rollBack();

            if (!empty($validated['image'])) {
                Storage::disk('public')
                    ->delete($validated['image']);
            }

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

        /**
     * ==========================================================
     * FORM EDIT DOKTER
     * ==========================================================
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view(
            'admin.doctors.edit',
            compact('doctor')
        );
    }

    /**
     * ==========================================================
     * UPDATE DOKTER
     * ==========================================================
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([

            'name' => 'required|max:255',

            'specialization' => 'required|max:255',

            'category' => 'required|max:100',

            'experience' => 'nullable|max:255',

            'description' => 'nullable',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Upload Foto Baru
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('image')) {

                /*
                | Hapus foto lama
                */

                if (
                    $doctor->image &&
                    Storage::disk('public')->exists($doctor->image)
                ) {
                    Storage::disk('public')
                        ->delete($doctor->image);
                }

                /*
                | Simpan foto baru
                */

                $validated['image'] = $request
                    ->file('image')
                    ->store('doctors', 'public');

            }

            /*
            |--------------------------------------------------------------------------
            | Update Database
            |--------------------------------------------------------------------------
            */

            $doctor->update($validated);

            DB::commit();

            return redirect()
                ->route('admin.doctors.index')
                ->with(
                    'success',
                    'Data dokter berhasil diperbarui.'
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
     * ==========================================================
     * HAPUS DOKTER
     * ==========================================================
     */
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Hapus Foto
            |--------------------------------------------------------------------------
            */

            if (
                $doctor->image &&
                Storage::disk('public')->exists($doctor->image)
            ) {

                Storage::disk('public')
                    ->delete($doctor->image);

            }

            /*
            |--------------------------------------------------------------------------
            | Hapus Data
            |--------------------------------------------------------------------------
            */

            $doctor->delete();

            DB::commit();

            return redirect()
                ->route('admin.doctors.index')
                ->with(
                    'success',
                    'Data dokter berhasil dihapus.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('admin.doctors.index')
                ->with(
                    'error',
                    'Gagal menghapus dokter.'
                );

        }
    }

    /**
 * ==========================================================
 * HALAMAN KELOLA AKUN LOGIN DOKTER
 * ==========================================================
 */
public function account(Doctor $doctor)
{
    $doctor->load('user');

    return view(
        'admin.doctors.account',
        compact('doctor')
    );
}

/**
 * ==========================================================
 * SIMPAN AKUN LOGIN DOKTER
 * ==========================================================
 */
public function saveAccount(Request $request, Doctor $doctor)
{
    if ($doctor->user) {

        return back()->with(
            'error',
            'Dokter sudah memiliki akun login.'
        );

    }

    $request->validate([

        'email' => [
            'required',
            'email',
            'unique:users,email'
        ],

        'password' => [
            'required',
            'confirmed',
            'min:6'
        ],

    ]);

    User::create([

        'doctor_id' => $doctor->id,

        'name' => $doctor->name,

        'email' => $request->email,

        'password' => Hash::make(
            $request->password
        ),

        'role' => 'doctor',

    ]);

    return redirect()

        ->route(
            'admin.doctors.account',
            $doctor->id
        )

        ->with(
            'success',
            'Akun login dokter berhasil dibuat.'
        );
}

/**
 * ==========================================================
 * RESET PASSWORD DOKTER
 * ==========================================================
 */
public function resetPassword(Request $request, Doctor $doctor)
{
    $request->validate([

        'password' => [
            'required',
            'confirmed',
            'min:6'
        ]

    ]);

    $doctor->user->update([

        'password' => Hash::make(
            $request->password
        )

    ]);

    return back()->with(

        'success',

        'Password berhasil diperbarui.'

    );

   
}
 /**
 * ==========================================================
 * KELOLA JADWAL DOKTER
 * ==========================================================
 */
public function schedules(Doctor $doctor)
{
    $doctor->load('schedules');

    return view(
        'admin.doctors.schedules',
        compact('doctor')
    );
}

/**
 * ==========================================================
 * SIMPAN JADWAL DOKTER
 * ==========================================================
 */
public function storeSchedule(Request $request, Doctor $doctor)
{
    $request->validate([
        'day' => 'required',
        'start_time' => 'required',
        'end_time' => 'required',
        'slot_duration' => 'required|numeric|min:5',
    ]);

    $doctor->schedules()->create([

        'day' => $request->day,

        'start_time' => $request->start_time,

        'end_time' => $request->end_time,

        'slot_duration' => $request->slot_duration,

        'is_active' => $request->boolean('is_active'),

    ]);

    return back()->with(
        'success',
        'Jadwal berhasil ditambahkan.'
    );
}

/**
 * ==========================================================
 * HAPUS JADWAL
 * ==========================================================
 */
public function deleteSchedule(DoctorSchedule $schedule)
{
    $schedule->delete();

    return back()->with(
        'success',
        'Jadwal berhasil dihapus.'
    );
}
}