<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->label('Nama Halaman'),
                TextInput::make('slug')
                    ->required()
                    ->disabled()
                    ->dehydrated() // Tetap dikirim ke database meski disabled
                    ->label('Slug (Statis)'),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    ->label('Konten Halaman'),
            ]);
    }
}