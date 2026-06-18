<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'mentor_id',
        'title',
        'description',
        'total_sessions',
        'duration_weeks',
        'price',
        'status',
    ];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}