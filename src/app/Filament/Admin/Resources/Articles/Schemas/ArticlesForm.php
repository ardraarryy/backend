<?php

namespace App\Filament\Admin\Resources\Articles\Schemas;

use App\Models\Article;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticlesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, callable $set) {
                        if (! blank($state)) {
                            $set('slug', Str::slug($state));
                        }
                    })
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(Article::class, 'slug', ignoreRecord: true)
                    ->helperText('Slug digunakan untuk URL artikel.')
                    ->columnSpanFull(),

                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('user_id')
                    ->label('Penulis')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->id())
                    ->required(),

                Select::make('type')
                    ->label('Tipe Konten')
                    ->options([
                        'article' => 'Artikel Berita',
                        'release' => 'Info Rilis Film',
                    ])
                    ->default('article')
                    ->required()
                    ->helperText('Pilih "Info Rilis Film" untuk halaman rilis.'),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'review' => 'Review',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        // Auto-set published_at when status changes to published
                        if ($state === 'published' && !$get('published_at')) {
                            $set('published_at', now());
                        }
                    }),

                DateTimePicker::make('published_at')
                    ->label('Tanggal Publish')
                    ->seconds(false)
                    ->default(now())
                    ->helperText('Wajib diisi jika status = Published')
                    ->required(fn (callable $get) => $get('status') === 'published'),


                FileUpload::make('image')
                    ->label('Gambar Utama')
                    ->image()
                    ->disk('public')
                    ->directory('articles')
                    ->imageEditor()
                    ->maxSize(4096)
                    ->helperText('Maksimal 4MB. Disarankan rasio 16:9.')
                    ->columnSpanFull(),

                Textarea::make('excerpt')
                    ->label('Ringkasan')
                    ->rows(3)
                    ->maxLength(500)
                    ->helperText('Ringkasan singkat untuk card berita di homepage.')
                    ->columnSpanFull(),

                RichEditor::make('content')
                    ->label('Konten Artikel')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_breaking')
                    ->label('Breaking News')
                    ->default(false)
                    ->helperText('Tampilkan di bagian breaking news.'),

                Toggle::make('is_trending')
                    ->label('Trending')
                    ->default(false)
                    ->helperText('Tampilkan di slider/topik trending.'),

                TextInput::make('views')
                    ->label('Views')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),

                Select::make('tags')
                    ->label('Tag / Topik Populer')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->helperText('Pilih tag yang berhubungan dengan artikel.')
                    ->columnSpanFull(),

                DatePicker::make('release_date')
                    ->label('Tanggal Rilis Film')
                    ->helperText('Diisi jika tipe konten adalah Info Rilis Film.'),

                TextInput::make('trailer_url')
                    ->label('URL Trailer')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://www.youtube.com/watch?v=...'),

                TextInput::make('director')
                    ->label('Sutradara')
                    ->maxLength(255),

                TextInput::make('producer')
                    ->label('Produser')
                    ->maxLength(255),

                TextInput::make('duration')
                    ->label('Durasi')
                    ->maxLength(255)
                    ->placeholder('Contoh: 120 menit'),

                TextInput::make('rating')
                    ->label('Rating Usia')
                    ->maxLength(255)
                    ->placeholder('Contoh: 13+, 17+, SU'),

                Textarea::make('cast')
                    ->label('Pemeran / Cast')
                    ->rows(3)
                    ->helperText('Pisahkan nama pemeran dengan koma.')
                    ->columnSpanFull(),

                TextInput::make('meta_title')
                    ->label('Meta Title SEO')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('meta_description')
                    ->label('Meta Description SEO')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}