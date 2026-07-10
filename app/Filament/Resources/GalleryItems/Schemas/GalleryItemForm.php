<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

// 1. PASTIKAN YANG DI-USE ADALAH SCHEMA
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class GalleryItemForm
{
    // 2. PERBAIKAN: Ganti Form menjadi Schema pada argumen dan return-nya
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('album')
                    ->required()
                    ->placeholder('Contoh: Kegiatan Wisuda 2026')
                    ->label('Nama Album Kegiatan'),
                    
                Select::make('type')
                    ->options([
                        'photo' => 'Foto',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->label('Tipe Berkas'),
                    
                FileUpload::make('file_path')
                    ->required()
                    ->disk('public') 
                    ->directory('gallery') 
                    ->label('Pilih Berkas'),
                    
                TextInput::make('caption')
                    ->label('Keterangan Singkat (Caption)'),
            ]);
    }
}