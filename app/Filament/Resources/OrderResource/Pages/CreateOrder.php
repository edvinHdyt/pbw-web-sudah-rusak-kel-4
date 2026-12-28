<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Pages\Concern\HasSelectTeknisiAction;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    use HasSelectTeknisiAction;

    protected static string $resource = OrderResource::class;

    protected static ?string $title = 'Pesanan Baru';

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Pesanan berhasil ditambahkan';
    }

    protected function afterCreate(): void
    {
        OrderResource::syncTeknisi($this->record);
    }
}
