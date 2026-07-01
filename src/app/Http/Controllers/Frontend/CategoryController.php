<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        abort_if(! $category->status, 404);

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
            ->article()
            ->where('category_id', $category->id)
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        $latestArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->article()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(9);

        $popularTags = Tag::query()
            ->withCount('articles')
            ->orderByDesc('articles_count')
            ->take(12)
            ->get();
        
        $stats = [
            'articles' => Article::query()
                ->published()
                ->article()
                ->where('category_id', $category->id)
                ->count(),

            'trending' => Article::query()
                ->published()
                ->where('is_trending', true)
                ->where('category_id', $category->id)
                ->count(),

            'categories' => Category::query()
                ->where('status', true)
                ->count(),
        ];

        return view('frontend.index', compact(
            'category',
            'categories',
            'breakingArticles',
            'trendingArticles',
            'featuredArticle',
            'latestArticles',
            'popularTags',
            'stats'
        ));
    }
}
