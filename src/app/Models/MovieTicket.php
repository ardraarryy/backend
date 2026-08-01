<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieTicket extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'poster',
        'synopsis',
        'genre',
        'duration',
        'rating',
        'age_rating',
        'price',
        'is_showing',
    ];

    /**
     * Relasi ke Jadwal
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}