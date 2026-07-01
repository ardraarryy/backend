<?php

namespace App\Filament\Admin\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('article_id')
                    ->label('Artikel')
                    ->relationship('article', 'title')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->helperText('Kosongkan jika komentar berasal dari pengunjung tanpa login.'),

                Select::make('parent_id')
                    ->label('Balasan Dari')
                    ->relationship('parent', 'content')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->helperText('Kosongkan jika ini komentar utama.'),

                Select::make('status')
                    ->label('Status Moderasi')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('name')
                    ->label('Nama Pengunjung')
                    ->rows(1)
                    ->maxLength(255)
                    ->helperText('Dipakai jika komentar berasal dari pengunjung tanpa login.'),

                Textarea::make('content')
                    ->label('Isi Komentar')
                    ->rows(5)
                    ->required()
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
