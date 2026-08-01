<?php

namespace App\Filament\Admin\Resources\Cinemas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CinemaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Bioskop')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Bioskop')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set(
                                'slug',
                                Str::slug($state)
                            )),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required(),

                        Select::make('city')
                            ->label('Kota')
                            ->options([
                                'Tangerang' => 'Tangerang',
                                'Tangerang Selatan' => 'Tangerang Selatan',
                                'Kabupaten Tangerang' => 'Kabupaten Tangerang',
                            ])
                            ->searchable()
                            ->required(),

                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->rows(3)
                            ->required(),

                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->placeholder('Contoh: 021-12345678'),

                        Toggle::make('is_active')
                            ->label('Bioskop Aktif')
                            ->default(true),

                    ])
                    ->columnSpanFull(),

            ]);
    }
}