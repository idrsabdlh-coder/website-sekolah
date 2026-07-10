<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class GalleryItemInfolist
{
    // KEMBALIKAN TYPEHINT-NYA KE Schema AGAR TIDAK ERROR
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('album')
                    ->label('Nama Album'),

                // Tetap gunakan ImageEntry agar pratinjau gambar muncul di panel admin
                ImageEntry::make('file_path')
                    ->label('Berkas Foto')
                    ->disk('public'),

                TextEntry::make('type')
                    ->label('Tipe Berkas'),

                TextEntry::make('caption')
                    ->label('Keterangan (Caption)')
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->label('Diperbarui Pada')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}