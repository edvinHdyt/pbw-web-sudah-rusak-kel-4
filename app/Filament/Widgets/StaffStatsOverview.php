<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use App\Utils\CheckRole;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StaffStatsOverview extends BaseWidget
{   
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $sedangDiservis = Service::where('tahap', 3)->count();
        $totalDiservis = Service::count();
        $selesaiDiservis = Service::where('tahap', 4)->count();

        return [
            Stat::make('Total Barang Sedang Diservis', (string) $sedangDiservis)
                ->icon('heroicon-o-clock')
                ->description('Seluruh barang yang sedang diservis dalam periode ini'),
            Stat::make('Total Barang Diservis', (string) $totalDiservis)
                ->icon('heroicon-o-wrench-screwdriver')
                ->description('Seluruh barang yang diservis dalam periode ini'),
            Stat::make('Total Barang Selesai Diservis', (string) $selesaiDiservis)
                ->icon('heroicon-o-check-circle')
                ->description('Seluruh barang yang selesai diservis dalam periode ini'),
        ];
    }

    public static function canView(): bool
    {
        return CheckRole::CheckIfAdminOrTeknisi();
    }
}
