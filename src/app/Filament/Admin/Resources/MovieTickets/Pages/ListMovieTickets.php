<?php

namespace App\Filament\Admin\Resources\MovieTickets\Pages;

use App\Filament\Admin\Resources\MovieTickets\MovieTicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMovieTickets extends ListRecords
{
    protected static string $resource = MovieTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
