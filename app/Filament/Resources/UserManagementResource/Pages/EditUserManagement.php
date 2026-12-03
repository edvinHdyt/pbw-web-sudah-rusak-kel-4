<?php

namespace App\Filament\Resources\UserManagementResource\Pages;

use App\Filament\Resources\UserManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Override;

class EditUserManagement extends EditRecord
{
    protected static string $resource = UserManagementResource::class;
    protected static ?string $breadcrumb = "Ubah";

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                    ->label('Hapus'),
        ];
    }

    protected function afterSave(): void
    {
        UserManagementResource::syncTeknisi($this->record);
    }
}
