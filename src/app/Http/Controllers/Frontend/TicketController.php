<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MovieTicket;
use App\Models\Cinema;
use App\Models\Schedule;
use App\Models\Category;

class TicketController extends Controller
{
    public function index()
    {
        // Film yang sedang tayang
        $movies = MovieTicket::where('is_showing', true)
            ->orderBy('title')
            ->get();

        // Bioskop yang aktif
        $cinemas = Cinema::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Jadwal aktif
        $schedules = Schedule::with([
                'movieTicket',
                'cinema',
                'studio',
            ])
            ->where('is_active', true)
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get();

        // Kategori
        $categories = Category::orderBy('name')->get();

        return view('frontend.tiket', compact(
            'movies',
            'cinemas',
            'schedules',
            'categories'
        ));
    }
}