<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $breakingArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->article()
            ->where('is_breaking', true)
            ->latest('published_at')
            ->take(6)
            ->get();

        $trendingArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('is_trending', true)
            ->latest('published_at')
            ->take(5)
            ->get();

        $featuredArticle = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        $latestArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->article()
            ->latest('published_at')
            ->paginate(50);
        
        $latestReleases = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->release()
            ->latest('release_date')
            ->take(50)
            ->get();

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
                ->count(),

            'trending' => Article::query()
                ->published()
                ->where('is_trending', true)
                ->count(),

            'categories' => Category::query()
                ->where('status', true)
                ->count(),
        ];

        return view('frontend.index', compact(
            'categories',
            'breakingArticles',
            'trendingArticles',
            'featuredArticle',
            'latestArticles',
            'popularTags',
            'latestReleases',
            'stats'
        ));
    }
}
