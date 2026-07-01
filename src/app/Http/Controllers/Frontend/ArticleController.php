<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        abort_if($article->status !== 'published', 404);
        abort_if($article->type !== 'article', 404);

        if ($article->published_at === null || $article->published_at->isFuture()) {
            abort(404);
        }

        $article->increment('views');

        $article->load([
            'category',
            'user',
            'tags',
            'approvedComments.user',
            'approvedComments.approvedReplies.user',
        ]);

        $categories = Category::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $tagIds = $article->tags->pluck('id');

        $relatedArticles = Article::query()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->where('id', '!=', $article->id)
            ->when(
                $tagIds->isNotEmpty(),
                function ($query) use ($tagIds) {
                    $query->whereHas('tags', function ($tagQuery) use ($tagIds) {
                        $tagQuery->whereIn('tags.id', $tagIds);
                    });
                },
                function ($query) use ($article) {
                    $query->where('category_id', $article->category_id);
                }
            )
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('frontend.artikel', compact(
            'article',
            'categories',
            'relatedArticles'
        ));
    }

    public function release(Article $article)
    {
        abort_if($article->status !== 'published', 404);
        abort_if($article->type !== 'release', 404);

        if ($article->published_at === null || $article->published_at->isFuture()) {
            abort(404);
        }

        $article->increment('views');

        $article->load([
            'category',
            'user',
            'tags',
        ]);

        $categories = Category::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $tagIds = $article->tags->pluck('id');

        $relatedArticles = Article::query()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->where('id', '!=', $article->id)
            ->when(
                $tagIds->isNotEmpty(),
                function ($query) use ($tagIds) {
                    $query->whereHas('tags', function ($tagQuery) use ($tagIds) {
                        $tagQuery->whereIn('tags.id', $tagIds);
                    });
                },
                function ($query) use ($article) {
                    $query->where('category_id', $article->category_id);
                }
            )
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('frontend.rilis', compact(
            'article',
            'categories',
            'relatedArticles'
        ));
    }
}
