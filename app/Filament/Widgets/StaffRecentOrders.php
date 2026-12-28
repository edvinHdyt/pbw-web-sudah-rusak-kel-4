<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use App\Utils\CheckRole;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StaffRecentOrders extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Daftar Pesanan';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Service::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('nama_customer')
                    ->label('Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_resi')
                    ->label('No. Resi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('keluhan')
                    ->label('Keluhan')
                    ->limit(40),
                Tables\Columns\TextColumn::make('status_perbaikan')
                    ->label('Status')
                    ->badge(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('all_orders')
                    ->label('Semua Pesanan')
                    ->url(function () {
                        return class_exists(\App\Filament\Resources\ServiceResource::class)
                            ? \App\Filament\Resources\ServiceResource::getUrl('index')
                            : '#';
                    }),
            ])
            ->paginated(false);
    }

    public static function canView(): bool
    {
        return CheckRole::CheckIfAdminOrTeknisi();
    }
}
