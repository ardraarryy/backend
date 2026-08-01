<?php

namespace App\Filament\Admin\Resources\Studios;

use App\Filament\Admin\Resources\Studios\Pages\CreateStudio;
use App\Filament\Admin\Resources\Studios\Pages\EditStudio;
use App\Filament\Admin\Resources\Studios\Pages\ListStudios;
use App\Filament\Admin\Resources\Studios\Schemas\StudioForm;
use App\Filament\Admin\Resources\Studios\Tables\StudiosTable;
use App\Models\Studio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudioResource extends Resource
{
    protected static ?string $model = Studio::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Studio';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTv;

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return 'Studio';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Studio';
    }

    public static function getNavigationLabel(): string
    {
        return 'Studio';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Studio::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return StudioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudiosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudios::route('/'),
            'create' => CreateStudio::route('/create'),
            'edit' => EditStudio::route('/{record}/edit'),
        ];
    }
}