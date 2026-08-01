<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;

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
            ->where('category_id', $category->id)
            ->where('is_breaking', true)
            ->latest('published_at')
            ->take(6)
            ->get();

        $trendingArticles = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('category_id', $category->id)
            ->where('is_trending', true)
            ->latest('published_at')
            ->take(5)
            ->get();

        $featuredArticle = Article::query()
            ->with(['category', 'user'])
            ->published()
            ->where('category_id', $category->id)
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        /*
         * Data utama kategori.
         * Tidak memakai ->article()
         * Tidak memakai ->release()
         *
         * Jadi semua konten yang memiliki category_id ini akan tampil,
         * baik Artikel Berita maupun Info Rilis Film.
         */
        $latestArticles = Article::query()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->take(48)
            ->get();

        /*
         * Dikosongkan agar halaman kategori tidak menampilkan section
         * Info Rilis Film secara terpisah.
         *
         * Rilis film tetap muncul di bagian konten kategori utama
         * karena $latestArticles sudah mengambil semua type.
         */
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
                ->where('category_id', $category->id)
                ->count(),

            'trending' => Article::query()
                ->published()
                ->where('category_id', $category->id)
                ->where('is_trending', true)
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
            'latestReleases',
            'popularTags',
            'stats'
        ));
    }
}