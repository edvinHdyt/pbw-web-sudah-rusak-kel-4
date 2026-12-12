<?php

namespace App\Filament\Resources\UserManagementResource\Pages;

use App\Filament\Resources\UserManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserManagement extends EditRecord
{
    protected static string $resource = UserManagementResource::class;
    protected static ?string $breadcrumb = "Ubah";

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal'),
        ];
    }

    protected function afterSave(): void
    {
        UserManagementResource::syncTeknisi($this->record);
    }
}
