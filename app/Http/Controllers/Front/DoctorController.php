<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('name')
            ->paginate(9);

        return view(
            'pages.doctors',
            compact('doctors')
        );
    }

    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view(
            'pages.doctor-detail',
            compact('doctor')
        );
    }
}