<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, callable $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                    ->label('Judul Berita'),
                TextInput::make('slug')
                    ->required()
                    ->unique('posts', 'slug', ignoreRecord: true)
                    ->label('Slug URL'),
                RichEditor::make('body')
                    ->required()
                    ->columnSpanFull()
                    ->label('Isi Berita'),
                FileUpload::make('thumbnail')
                    ->image()
                    ->directory('news_thumbnails')
                    ->label('Foto Sampul'),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->default(now())
                    ->required(),
            ]);
    }
}