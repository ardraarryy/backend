<?php

namespace App\Filament\Admin\Resources\MovieTickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MovieTicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('poster')
                    ->label('Poster')
                    ->disk('public')
                    ->square()
                    ->size(70)
                    ->defaultImageUrl(asset('images/no-image.png')),

                TextColumn::make('title')
                    ->label('Judul Film')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('genre')
                    ->label('Genre')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('synopsis')
                    ->label('Sinopsis')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->synopsis)
                    ->wrap(),

                TextColumn::make('duration')
                    ->label('Durasi')
                    ->suffix(' Menit')
                    ->sortable(),

                TextColumn::make('rating')
                    ->label('IMDb')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(
                        fn ($state) => 'Rp' . number_format($state, 0, ',', '.')
                    )
                    ->sortable(),

                IconColumn::make('is_showing')
                    ->label('Sedang Tayang')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

            ])

            ->recordActions([

                EditAction::make(),

                DeleteAction::make(),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}