<?php

namespace App\Filament\Widgets;

use App\Enums\EnumStatusOrder;
use App\Models\Order;
use App\Utils\CheckRole;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SuperAdminStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $pollingInterval = null;
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $year = (int) ($this->filters['tanggal_order'] ?? now()->year);
        $user = Auth::user();

        $query = Order::query()
            ->join('status_orders', 'orders.id_status', '=', 'status_orders.id_status_order')
            ->whereBetween('orders.tanggal_order', [
                "{$year}-01-01",
                "{$year}-12-31",
            ]);

        if (CheckRole::CheckIfTeknisi() && $user) {
            $teknisiId = $user->id_user ?? $user->getKey();
            $query->where('orders.id_teknisi', $teknisiId);
        }

        $counts = $query
            ->selectRaw('status_orders.nama_status, COUNT(*) as total')
            ->groupBy('status_orders.nama_status')
            ->pluck('total', 'nama_status');

        $totalPengecekan = ($counts[EnumStatusOrder::PENGECEKAN->value] ?? 0)
            + ($counts[EnumStatusOrder::MENUNGGU_KONFIRMASI->value] ?? 0);

        $totalProsesService = $counts[EnumStatusOrder::PROSES_SERVICE->value] ?? 0;

        $totalSelesai = ($counts[EnumStatusOrder::SELESAI->value] ?? 0)
            + ($counts[EnumStatusOrder::DIBATALKAN->value] ?? 0);

        return [
            Stat::make("Barang Sedang Di Cek", $totalPengecekan)
                ->icon("fas-magnifying-glass-arrow-right")
                ->description("Total barang yang di cek per " . $year),
            Stat::make("Barang Diservis", $totalProsesService)
                ->icon("fas-spinner")
                ->description("Total barang yang sedang di servis per " . $year),
            Stat::make("Barang Selesai Diservis", $totalSelesai)
                ->icon("fas-circle-check")
                ->description("Total barang selesai servis per " . $year),
        ];
    }

    public static function canView(): bool
    {
        return CheckRole::CheckIfSuperAdmin()
            || CheckRole::CheckIfAdmin()
            || CheckRole::CheckIfTeknisi();
    }
}