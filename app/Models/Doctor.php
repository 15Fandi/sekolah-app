<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;
use App\Models\DoctorSchedule;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'category',
        'description',
        'image',
        'experience',
    ];

    public function bookings()
{
return $this->hasMany(Booking::class);
}

public function schedules()
{
    return $this->hasMany(DoctorSchedule::class);
}

public function user()
{
    return $this->hasOne(User::class);
}

}