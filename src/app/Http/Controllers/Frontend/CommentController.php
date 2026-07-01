<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        abort_if($article->status !== 'published', 404);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        $article->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'name' => auth()->check()
                ? auth()->user()->name
                : ($validated['name'] ?? 'Pengunjung'),
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Komentar berhasil dikirim dan menunggu moderasi admin.'
        );
    }
}
