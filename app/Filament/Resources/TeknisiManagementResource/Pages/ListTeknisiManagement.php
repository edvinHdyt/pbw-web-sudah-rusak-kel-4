<?php

namespace App\Filament\Resources\TeknisiManagementResource\Pages;

use App\Filament\Resources\TeknisiManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeknisiManagement extends ListRecords
{
    protected static string $resource = TeknisiManagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make()
            // ->label('Tambah Teknisi'),
        ];
    }
}
