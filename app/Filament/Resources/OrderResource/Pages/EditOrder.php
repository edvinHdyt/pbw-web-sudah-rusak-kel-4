<?php

namespace App\Filament\Resources\OrderResource\Pages;


use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Pages\Concern\HasSelectTeknisiAction;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    use HasSelectTeknisiAction;
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal')
                    ->after(fn() => $this->beforeSave()),
        ];
    }

    protected function beforeSave():void
    {
       OrderResource::resetTeknisiStatus($this->record);
    }

    protected function afterSave():void
    {
        OrderResource::syncTeknisi($this->record);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
