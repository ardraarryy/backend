<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Article;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $totalArticles = Article::query()
            ->where('type', 'article')
            ->count();

        $totalReleases = Article::query()
            ->where('type', 'release')
            ->count();

        $publishedArticles = Article::query()
            ->where('type', 'article')
            ->where('status', 'published')
            ->count();

        $draftArticles = Article::query()
            ->where('type', 'article')
            ->where('status', 'draft')
            ->count();

        $publishedReleases = Article::query()
            ->where('type', 'release')
            ->where('status', 'published')
            ->count();

        $draftReleases = Article::query()
            ->where('type', 'release')
            ->where('status', 'draft')
            ->count();

        return [
            Stat::make('Total Berita', $totalArticles)
                ->description($publishedArticles . ' publish, ' . $draftArticles . ' draft')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary'),

            Stat::make('Total Rilis Film', $totalReleases)
                ->description($publishedReleases . ' publish, ' . $draftReleases . ' draft')
                ->descriptionIcon('heroicon-m-film')
                ->color('success'),
        ];
    }
}
