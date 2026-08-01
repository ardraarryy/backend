<?php

namespace App\Filament\Admin\Resources\MovieTickets\Pages;

use App\Filament\Admin\Resources\MovieTickets\MovieTicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMovieTicket extends CreateRecord
{
    protected static string $resource = MovieTicketResource::class;
}
