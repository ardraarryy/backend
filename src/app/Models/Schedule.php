<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'movie_ticket_id',
        'cinema_id',
        'studio_id',
        'show_date',
        'show_time',
        'capacity',
        'is_active',
    ];

    /**
     * Relasi ke Film
     */
    public function movieTicket(): BelongsTo
    {
        return $this->belongsTo(MovieTicket::class);
    }

    /**
     * Relasi ke Bioskop
     */
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    /**
     * Relasi ke Studio
     */
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }
}