<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
        protected $fillable = [
        'user_id',  // tambahkan
        'name',
        'category',
        'photo',
        'skill',
        'bio',      // tambahkan
        'rating',
        'price',
        'tags',
        'banner',
        'linkedin',    // tambahkan
        'portfolio',   // tambahkan
        'experience',  // tambahkan
    ];
    protected $casts = [
        'tags' => 'array', // otomatis decode JSON
    ];

    // Relasi ke sesi
    public function sessions()
    {
        return $this->hasMany(Session::class, 'mentor_id');
    }

    // Relasi ke reviews
    public function reviews()
    {
        return $this->hasMany(Review::class, 'mentor_id');
    }

    // Rating otomatis dari rata-rata review
    public function getAverageRatingAttribute()
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round($avg, 1) : 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}