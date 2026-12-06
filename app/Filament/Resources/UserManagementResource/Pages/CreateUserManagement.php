<?php

namespace App\Filament\Resources\UserManagementResource\Pages;

use App\Filament\Resources\UserManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserManagement extends CreateRecord
{
    protected static string $resource = UserManagementResource::class;
    protected static ?string $breadcrumb = "Tambah";

    protected function afterCreate():void
    {
        UserManagementResource::syncTeknisi($this->record);
    }
}
