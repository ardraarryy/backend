<?php

namespace App\Filament\Admin\Resources\MovieTickets\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MovieTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Film')
                    ->schema([

                        FileUpload::make('poster')
                            ->label('Poster Film')
                            ->image()
                            ->disk('public')
                            ->directory('movie-posters')
                            ->visibility('public')
                            ->imageEditor()
                            ->preserveFilenames(false)
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Film')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set(
                                'slug',
                                Str::slug($state)
                            )),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required(),

                        Select::make('genre')
                            ->label('Genre')
                            ->options([
                                'Aksi'      => 'Aksi',
                                'Drama'     => 'Drama',
                                'Horor'     => 'Horor',
                                'Romantis'  => 'Romantis',
                                'Komedi'    => 'Komedi',
                                'Animasi'   => 'Animasi',
                                'Sci-Fi'    => 'Sci-Fi',
                            ])
                            ->searchable()
                            ->required(),

                        TextInput::make('duration')
                            ->label('Durasi (Menit)')
                            ->numeric()
                            ->required(),

                        TextInput::make('rating')
                            ->label('Rating IMDb')
                            ->numeric()
                            ->step(0.1)
                            ->minValue(0)
                            ->maxValue(10)
                            ->required(),

                        Select::make('age_rating')
                            ->label('Kategori Usia')
                            ->options([
                                'SU'  => 'SU',
                                '13+' => '13+',
                                '17+' => '17+',
                                '21+' => '21+',
                            ])
                            ->required(),

                        TextInput::make('price')
                            ->label('Harga Tiket')
                            ->prefix('Rp')
                            ->required()
                            ->helperText('Contoh: 40000 atau 40.000')
                            ->dehydrateStateUsing(fn ($state) => (int) str_replace('.', '', $state)),

                        Toggle::make('is_showing')
                            ->label('Sedang Tayang')
                            ->default(true),

                        Textarea::make('synopsis')
                            ->label('Sinopsis')
                            ->rows(6)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

            ]);
    }
}