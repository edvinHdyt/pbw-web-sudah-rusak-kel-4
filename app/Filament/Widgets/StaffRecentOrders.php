<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Utils\CheckRole;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StaffRecentOrders extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Daftar Pesanan';

    public function table(Table $table): Table
    {
        $user = Auth::user();

        return $table
            ->query(function () use ($user): Builder {
                $query = Order::query()
                    ->with(['status', 'teknisi'])
                    ->latest('orders.tanggal_order');

                if (CheckRole::CheckIfTeknisi() && $user) {
                    $teknisiId = $user->id_user ?? $user->getKey();
                    $query->where('orders.id_teknisi', $teknisiId);
                }

                return $query;
            })
            ->columns([
                Tables\Columns\TextColumn::make('nama_customers')
                    ->label('Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_resi')
                    ->label('No. Resi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('keluhan')
                    ->label('Keluhan')
                    ->limit(40),
                Tables\Columns\TextColumn::make('status.nama_status')
                    ->label('Status')
                    ->badge()
                    ->searchable()
                    ->color(fn (?string $state) => match (strtolower($state ?? '')) {
                        'menunggu konfirmasi' => 'warning',
                        'pengecekan'          => 'info',
                        'proses service'      => 'primary',
                        'selesai'             => 'success',
                        'dibatalkan'          => 'danger',
                        default               => 'gray',
                    }),
            ])
            ->headerActions([
                Tables\Actions\Action::make('all_orders')
                    ->label('Semua Pesanan')
                    ->url(function () {
                        if (class_exists(\App\Filament\Resources\OrderResource::class)) {
                            return \App\Filament\Resources\OrderResource::getUrl('index');
                        }

                        return class_exists(\App\Filament\Resources\ServiceResource::class)
                            ? \App\Filament\Resources\ServiceResource::getUrl('index')
                            : '#';
                    }),
            ])
            ->paginated([5]);
    }

    public static function canView(): bool
    {
        return CheckRole::CheckIfAdminOrTeknisi();
    }
}
