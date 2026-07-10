<?php

namespace App\Filament\Resources\GalleryItems\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('album')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Album'),
                TextColumn::make('type')
                    ->badge()
                    ->label('Tipe'),
                TextColumn::make('caption')
                    ->limit(30)
                    ->label('Keterangan'),
            ]);
    }
}