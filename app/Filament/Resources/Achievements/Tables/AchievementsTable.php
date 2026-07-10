<?php

namespace App\Filament\Resources\Achievements\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class AchievementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->label('Nama Prestasi'),
                TextColumn::make('category')
                    ->badge()
                    ->label('Kategori'),
                TextColumn::make('level')
                    ->label('Tingkat'),
                TextColumn::make('year')
                    ->sortable()
                    ->label('Tahun'),
            ]);
    }
}