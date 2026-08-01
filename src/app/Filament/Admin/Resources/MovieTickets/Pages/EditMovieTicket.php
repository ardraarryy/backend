<?php

namespace App\Filament\Admin\Resources\MovieTickets\Pages;

use App\Filament\Admin\Resources\MovieTickets\MovieTicketResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMovieTicket extends EditRecord
{
    protected static string $resource = MovieTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
