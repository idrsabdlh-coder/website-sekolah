<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Konfigurasi')
                    ->schema([
                        TextInput::make('label')
                            ->label('Nama Pengaturan')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('text_value')
                            ->label('Isi Teks')
                            ->hidden(fn ($record) => !$record || $record->type !== 'text')
                            ->required(fn ($record) => $record && $record->type === 'text')
                            ->dehydrated(fn ($record) => $record && $record->type === 'text'),

                        RichEditor::make('textarea_value')
                            ->label('Isi Deskripsi/Sambutan')
                            ->hidden(fn ($record) => !$record || $record->type !== 'textarea')
                            ->required(fn ($record) => $record && $record->type === 'textarea')
                            ->dehydrated(fn ($record) => $record && $record->type === 'textarea'),

                        FileUpload::make('file_value')
                            ->label(fn ($record) => $record && $record->label
                                ? 'Unggah ' . $record->label
                                : 'Unggah Berkas')
                            ->hidden(fn ($record) => !$record || $record->type !== 'file')
                            ->dehydrated(fn ($record) => $record && $record->type === 'file')
                            ->directory('settings')
                            ->image()
                            ->maxSize(2048),
                    ])
            ]);
    }
}