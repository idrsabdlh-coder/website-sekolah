<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages;
use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Models\Setting;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-cog-6-tooth';
    }

    protected static ?string $navigationLabel = 'Pengaturan Situs';
    protected static ?string $modelLabel = 'Pengaturan';
    protected static ?string $pluralModelLabel = 'Pengaturan';

    public static function getNavigationGroup(): ?string
    {
        return 'Sistem';
    }

    public static function form(Schema $schema): Schema
    {
        return SettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Daftar Pengaturan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('group')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),
                TextColumn::make('value')
                    ->label('Nilai Saat Ini')
                    ->limit(50)
                    ->html()
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->type === 'file' && $state) {
                            return '<span class="text-xs text-success">Berkas Gambar Terunggah</span>';
                        }
                        return e($state);
                    }),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
