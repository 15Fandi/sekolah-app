<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Booking extends Model
{
    protected $fillable = [

        'doctor_id',

        'patient_name',

        'phone',

        'email',

        'booking_date',

        'booking_time',

        'complaint',

        'status',

    ];

    protected $casts = [

        'booking_date' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPE
    |--------------------------------------------------------------------------
    */

    public function scopePending(Builder $query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed(Builder $query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCompleted(Builder $query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled(Builder $query)
    {
        return $query->where('status', 'cancelled');
    }
}