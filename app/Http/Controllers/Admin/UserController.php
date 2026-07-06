<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR USER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::with('doctor')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.users.index',
            compact(
                'users',
                'search'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH USER
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $doctors = Doctor::orderBy('name')->get();

        return view(
            'admin.users.create',
            compact('doctors')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN USER
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|max:255',

            'email' => 'required|email|unique:users',

            'password' => 'required|min:6',

            'role' => 'required',

            'doctor_id' => 'nullable|exists:doctors,id',

        ]);

        DB::beginTransaction();

        try {

            User::create([

                'name' => $request->name,

                'email' => $request->email,

                'password' => Hash::make($request->password),

                'role' => $request->role,

                'doctor_id' => $request->doctor_id,

            ]);

            DB::commit();

            return redirect()
                ->route('admin.users.index')
                ->with(
                    'success',
                    'User berhasil dibuat.'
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

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'admin.users.edit',
            compact(
                'user',
                'doctors'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email,' . $user->id,

            'role' => 'required',

            'doctor_id' => 'nullable|exists:doctors,id',

        ]);

        DB::beginTransaction();

        try {

            $data = [

                'name' => $request->name,

                'email' => $request->email,

                'role' => $request->role,

                'doctor_id' => $request->doctor_id,

            ];

            if ($request->filled('password')) {

                $data['password'] = Hash::make($request->password);

            }

            $user->update($data);

            DB::commit();

            return redirect()
                ->route('admin.users.index')
                ->with(
                    'success',
                    'User berhasil diperbarui.'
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

    /*
    |--------------------------------------------------------------------------
    | HAPUS USER
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return back()->with(
            'success',
            'User berhasil dihapus.'
        );
    }
}