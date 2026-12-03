<?php

namespace App\Filament\Resources\TeknisiManagementResource\Pages;

use App\Filament\Resources\TeknisiManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTeknisiManagement extends EditRecord
{
    protected static string $resource = TeknisiManagementResource::class;
    protected static ?string $breadcrumb = "Ubah";

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
