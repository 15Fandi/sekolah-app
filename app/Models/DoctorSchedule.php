<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    protected $fillable = [
    'doctor_id',
    'day',
    'start_time',
    'end_time',
    'slot_duration',
    'is_active',
];

protected $casts = [

    'is_active' => 'boolean',

];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}