<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['text_value'] = $data['value'] ?? null;
        $data['textarea_value'] = $data['value'] ?? null;
        $data['file_value'] = $data['value'] ?? null;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $type = $this->record->type;

        $data['value'] = match ($type) {
            'text' => $data['text_value'] ?? null,
            'textarea' => $data['textarea_value'] ?? null,
            'file' => $data['file_value'] ?? null,
            default => null,
        };

        unset($data['text_value'], $data['textarea_value'], $data['file_value']);

        return $data;
    }
}