<?php

namespace App\Filament\Admin\Resources\Schedules\Schemas;

use App\Models\Studio;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Jadwal Penayangan')
                    ->schema([

                        Select::make('movie_ticket_id')
                            ->label('Film')
                            ->relationship('movieTicket', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('cinema_id')
                            ->label('Bioskop')
                            ->relationship('cinema', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),

                        Select::make('studio_id')
                            ->label('Studio')
                            ->options(function (Get $get) {

                                $cinemaId = $get('cinema_id');

                                if (! $cinemaId) {
                                    return [];
                                }

                                return Studio::where('cinema_id', $cinemaId)
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->toArray();

                            })
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('show_date')
                            ->label('Tanggal Tayang')
                            ->native(false)
                            ->required(),

                        TimePicker::make('show_time')
                            ->label('Jam Tayang')
                            ->seconds(false)
                            ->required(),

                        TextInput::make('capacity')
                            ->label('Kapasitas Kursi')
                            ->numeric()
                            ->default(100)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Jadwal Aktif')
                            ->default(true),

                    ])
                    ->columns(2),

            ]);
    }
}