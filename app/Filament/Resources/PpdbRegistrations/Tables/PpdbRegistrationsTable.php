<?php

namespace App\Filament\Resources\PpdbRegistrations\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\SelectFilter;

class PpdbRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Siswa'),

                TextColumn::make('registration_path')
                    ->badge()
                    ->label('Jalur'),

                TextColumn::make('parent_phone')
                    ->label('No. HP'),

                SelectColumn::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak'  => 'Ditolak',
                    ])
                    ->selectablePlaceholder(false)
                    ->label('Status'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Tanggal Daftar'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak'  => 'Ditolak',
                    ]),

                SelectFilter::make('registration_path')
                    ->options([
                        'reguler'  => 'Reguler',
                        'prestasi' => 'Prestasi',
                        'afirmasi' => 'Afirmasi',
                    ])
                    ->label('Jalur'),
            ]);
    }
}