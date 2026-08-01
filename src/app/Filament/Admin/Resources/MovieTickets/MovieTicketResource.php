<?php

namespace App\Filament\Admin\Resources\MovieTickets;

use App\Filament\Admin\Resources\MovieTickets\Pages\CreateMovieTicket;
use App\Filament\Admin\Resources\MovieTickets\Pages\EditMovieTicket;
use App\Filament\Admin\Resources\MovieTickets\Pages\ListMovieTickets;
use App\Filament\Admin\Resources\MovieTickets\Schemas\MovieTicketForm;
use App\Filament\Admin\Resources\MovieTickets\Tables\MovieTicketsTable;
use App\Models\MovieTicket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MovieTicketResource extends Resource
{
    protected static ?string $model = MovieTicket::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $navigationLabel = 'Tiket Film';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return 'Tiket Film';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Tiket Film';
    }

    public static function getNavigationLabel(): string
    {
        return 'Tiket Film';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) MovieTicket::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return MovieTicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MovieTicketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMovieTickets::route('/'),
            'create' => CreateMovieTicket::route('/create'),
            'edit' => EditMovieTicket::route('/{record}/edit'),
        ];
    }
}