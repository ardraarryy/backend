<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cinema extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'city',
        'address',
        'phone',
        'is_active',
    ];

    /**
     * Relasi ke Jadwal
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Relasi ke Studio
     */
    public function studios(): HasMany
    {
        return $this->hasMany(Studio::class);
    }
}