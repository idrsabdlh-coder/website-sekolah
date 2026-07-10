<?php

namespace App\Filament\Resources\Achievements\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->placeholder('Contoh: Juara 1 Panahan Tingkat Kabupaten')
                    ->label('Nama Prestasi'),
                Select::make('category')
                    ->options([
                        'akademik' => 'Akademik',
                        'non-akademik' => 'Non-Akademik',
                    ])
                    ->required()
                    ->label('Kategori'),
                TextInput::make('level')
                    ->placeholder('Contoh: Kabupaten, Provinsi, Nasional')
                    ->label('Tingkat Kualifikasi'),
                TextInput::make('year')
                    ->numeric()
                    ->required()
                    ->label('Tahun Perolehan'),
                FileUpload::make('image')
                    ->image()
                    ->directory('achievements')
                    ->label('Foto Sertifikat / Piala'),
            ]);
    }
}