<?php

namespace App\Filament\Admin\Resources\Cinemas;

use App\Filament\Admin\Resources\Cinemas\Pages\CreateCinema;
use App\Filament\Admin\Resources\Cinemas\Pages\EditCinema;
use App\Filament\Admin\Resources\Cinemas\Pages\ListCinemas;
use App\Filament\Admin\Resources\Cinemas\Schemas\CinemaForm;
use App\Filament\Admin\Resources\Cinemas\Tables\CinemasTable;
use App\Models\Cinema;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CinemaResource extends Resource
{
    protected static ?string $model = Cinema::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Bioskop';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return 'Bioskop';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Bioskop';
    }

    public static function getNavigationLabel(): string
    {
        return 'Bioskop';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Cinema::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return CinemaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CinemasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCinemas::route('/'),
            'create' => CreateCinema::route('/create'),
            'edit' => EditCinema::route('/{record}/edit'),
        ];
    }
}