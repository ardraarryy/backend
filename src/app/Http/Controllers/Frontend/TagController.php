<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function show(Tag $tag)
    {
        $categories = Category::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $breakingArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('is_breaking', true)
            ->latest('published_at')
            ->take(6)
            ->get();

        $trendingArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('is_trending', true)
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->latest('published_at')
            ->take(5)
            ->get();

        $latestArticles = Article::query()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->latest('published_at')
            ->take(48)
            ->get();

        $featuredArticle = Article::query()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->where('is_featured', true)
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->latest('published_at')
            ->first();

        $latestReleases = collect();

        $popularTags = Tag::query()
            ->withCount([
                'articles' => function ($query) {
                    $query->published();
                },
            ])
            ->orderByDesc('articles_count')
            ->take(12)
            ->get();

        $stats = [
            'articles' => Article::query()
                ->published()
                ->whereHas('tags', function ($query) use ($tag) {
                    $query->where('tags.id', $tag->id);
                })
                ->count(),

            'trending' => Article::query()
                ->published()
                ->where('is_trending', true)
                ->whereHas('tags', function ($query) use ($tag) {
                    $query->where('tags.id', $tag->id);
                })
                ->count(),

            'categories' => Category::query()
                ->where('status', true)
                ->count(),
        ];

        return view('frontend.index', compact(
            'tag',
            'categories',
            'breakingArticles',
            'trendingArticles',
            'featuredArticle',
            'latestArticles',
            'latestReleases',
            'popularTags',
            'stats'
        ));
    }
}
