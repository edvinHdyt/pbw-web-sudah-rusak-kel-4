<?php

namespace App\Filament\Pages;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class Dashboard extends BaseDashboard{
    use HasFiltersForm;

    public function filtersForm(Form $form): Form
    {
        $yearNow = now()->year;
        $listYears = Order::query()
            ->selectRaw('DISTINCT YEAR(tanggal_order) as tahun')
            ->orderBy('tahun')
            ->pluck('tahun', 'tahun')
            ->toArray();

        if (! isset($listYears[$yearNow])) {
            $listYears = [$yearNow => $yearNow] + $listYears;
        }
        return $form
            ->schema([
                Select::make('tanggal_order')
                ->label('Filter Tahun')
                ->options($listYears)
                ->default($yearNow)
                ->selectablePlaceholder(false)
            ]);
    }

    public function getHeading(): string | Htmlable{
      return "Dashboard";
    }

    #[Override]
    public function getSubheading(): string|Htmlable|null
    {
        $name = auth()->user()->nama;

        return 'Selamat datang, '. $name."!";
    }
}
