<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Utils\CheckRole;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Transactions extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationGroup = 'Menu Master';
    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $title = 'Transaksi';
    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.transactions';

    public ?string $startDate = null;
    public ?string $endDate = null;
    public string $search = '';

    public static function canAccess(): bool
    {
        return CheckRole::CheckIfSuperAdmin();
    }

    public function updatedStartDate(): void
    {
        if (! empty($this->startDate) && ! empty($this->endDate) && $this->startDate > $this->endDate) {
            $this->endDate = $this->startDate;
        }

        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        if (! empty($this->startDate) && ! empty($this->endDate) && $this->endDate < $this->startDate) {
            $this->endDate = $this->startDate;

            Notification::make()
                ->title('End Date tidak boleh lebih awal dari Start Date.')
                ->warning()
                ->send();
        }

        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->search = '';
        $this->resetPage();
    }

    protected function getFilteredQuery(): Builder
    {
        $query = Order::query()->with(['device.merk', 'status', 'teknisi', 'statusPayment']);

        if (! empty($this->startDate)) {
            $query->whereDate('tanggal_order', '>=', $this->startDate);
        }

        if (! empty($this->endDate)) {
            $query->whereDate('tanggal_order', '<=', $this->endDate);
        }

        $search = trim($this->search);
        if ($search !== '') {
            $hasNoResi = Schema::hasColumn('orders', 'no_resi');

            $query->where(function (Builder $q) use ($search, $hasNoResi) {
                $q->where('nama_customers', 'like', "%{$search}%")
                    ->orWhere('nomor_telpon', 'like', "%{$search}%")
                    ->when($hasNoResi, fn (Builder $sub) => $sub->orWhere('no_resi', 'like', "%{$search}%"))
                    ->orWhereHas('device', function (Builder $deviceQuery) use ($search) {
                        $deviceQuery->where('model', 'like', "%{$search}%")
                            ->orWhereHas('merk', fn (Builder $merkQuery) => $merkQuery->where('merk', 'like', "%{$search}%"));
                    })
                    ->orWhereHas('teknisi', fn (Builder $teknisiQuery) => $teknisiQuery->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('status', fn (Builder $statusQuery) => $statusQuery->where('nama_status', 'like', "%{$search}%"))
                    ->orWhereHas('statusPayment', fn (Builder $statusQuery) => $statusQuery->where('status', 'like', "%{$search}%"));
            });
        }

        return $query->latest('tanggal_order')->latest('created_at');
    }

    public function downloadCsv(): StreamedResponse
    {
        $rows = $this->getFilteredQuery()->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No',
                'Nama Customer',
                'Nomor Telepon',
                'Device',
                'Teknisi',
                'Status',
                'Status Pembayaran',
                'Tanggal Transaksi',
                'Harga Akhir',
            ]);

            foreach ($rows as $index => $item) {
                $rawStatusPayment = $item->statusPayment?->status;
                $statusPembayaranLabel = $rawStatusPayment instanceof \BackedEnum
                    ? $rawStatusPayment->value
                    : (string) ($rawStatusPayment ?? '-');

                $deviceLabel = trim(($item->device->merk->merk ?? '') . ' ' . ($item->device->model ?? '')) ?: '-';
                $teknisiLabel = $item->teknisi->nama ?? '-';
                $statusLabel = $item->status->nama_status ?? '-';
                $dateLabel = $item->tanggal_order
                    ? Carbon::parse($item->tanggal_order)->translatedFormat('d F Y')
                    : '-';
                $priceLabel = 'Rp. ' . number_format((int) ($item->harga_akhir ?? 0), 2, ',', '.');

                fputcsv($handle, [
                    $item->no_resi ?? ($index + 1),
                    $item->nama_customers ?? '-',
                    $item->nomor_telpon ?? '-',
                    $deviceLabel,
                    $teknisiLabel,
                    $statusLabel,
                    $statusPembayaranLabel,
                    $dateLabel,
                    $priceLabel,
                ]);
            }

            fclose($handle);
        }, 'transactions-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function getViewData(): array
    {
        return [
            'transactions' => $this->getFilteredQuery()->paginate(10),
        ];
    }
}
