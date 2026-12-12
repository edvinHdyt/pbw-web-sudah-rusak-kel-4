<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Utils\CheckRole;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class SuperAdminBarChart extends ChartWidget
{
    use InteractsWithPageFilters;
    protected static ?string $pollingInterval = null;
    protected static ?string $heading = 'Diagram Barang Servis';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;
    protected function getData(): array
    {
       $tahun = (int) ($this->filters['tanggal_order'] ?? now()->year);

        $orderPerBulan = Order::query()
            ->whereYear('tanggal_order', $tahun)
            ->selectRaw('MONTH(tanggal_order) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $data = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $data[] = $orderPerBulan[$bulan] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Banyak Barang Servis',
                    'data' => $data,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    public static function canView(): bool{
       return CheckRole::CheckIfSuperAdmin();
    }
}
