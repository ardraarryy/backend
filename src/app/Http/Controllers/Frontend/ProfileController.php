<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $commentsCount = $user->comments()->count();

        $approvedCommentsCount = $user->comments()
            ->where('status', 'approved')
            ->count();

        return view('frontend.profile', compact(
            'user',
            'commentsCount',
            'approvedCommentsCount'
        ));
    }
}
