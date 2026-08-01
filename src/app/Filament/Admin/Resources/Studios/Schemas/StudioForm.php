<?php

namespace App\Filament\Admin\Resources\Studios\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Studio')
                    ->schema([

                        Select::make('cinema_id')
                            ->label('Bioskop')
                            ->relationship('cinema', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('name')
                            ->label('Nama Studio')
                            ->placeholder('Contoh: Studio 1, Premiere, IMAX')
                            ->required()
                            ->maxLength(100),

                        Toggle::make('is_active')
                            ->label('Studio Aktif')
                            ->default(true),

                    ])
                    ->columns(2),

            ]);
    }
}