<?php

namespace App\Filament\Resources\OrderResource\Pages\Concern;

use App\Enums\EnumsStatusTeknisi;
use App\Models\Teknisi;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;

trait HasSelectTeknisiAction{
    public function pilihTeknisiAction(): Action
    {
        return Action::make('pilihTeknisi')
            ->modalHeading('Teknisi Belum Dipilih')
            ->modalDescription('Untuk mengubah status selain Menunggu Konfirmasi, silakan pilih teknisi terlebih dahulu!')
            ->modalIcon('fas-triangle-exclamation')
            ->modalIconColor('warning')
            ->modalWidth('md')
            ->modalSubmitActionLabel('Pilih & Terapkan')
            ->modalCancelActionLabel('Batal')
            ->closeModalByClickingAway(false)
            ->form([
                Select::make('id_teknisi')
                    ->label('Teknisi')
                    ->options(function (): array {
                        $availableUserIds = Teknisi::query()
                            ->whereHas('statusTeknisi', fn ($q) => $q->where('status', EnumsStatusTeknisi::TERSEDIA->value))
                            ->pluck('id_user');

                        return User::query()
                            ->whereIn('id_user', $availableUserIds)
                            ->pluck('nama', 'id_user')
                            ->all();
                    })
                    ->placeholder('Pilih teknisi yang tersedia')
                    ->searchable()
                    ->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                $this->data['id_teknisi'] = $data['id_teknisi'];

                if (filled($arguments['target_status'] ?? null)) {
                    $this->data['id_status'] = $arguments['target_status'];
                }
            });
    }
}
