<x-filament-panels::page>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">

        <!-- Filter & Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

            <div class="flex flex-wrap items-end gap-3">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-xs font-medium text-slate-600 mb-1">
                        Tanggal Awal
                    </label>
                    <input id="start_date"
                           wire:model.live="startDate"
                           type="date"
                           @if($endDate) max="{{ $endDate }}" @endif
                           class="rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-50 focus:bg-white px-3 py-2 text-xs sm:text-sm text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-xs font-medium text-slate-600 mb-1">
                        Tanggal Akhir
                    </label>
                    <input id="end_date"
                           wire:model.live="endDate"
                           type="date"
                           @if($startDate) min="{{ $startDate }}" @endif
                           class="rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-50 focus:bg-white px-3 py-2 text-xs sm:text-sm text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                </div>

                <!-- Reset Filter -->
                @if ($startDate || $endDate || $search !== '')
                    <button type="button"
                            wire:click="resetFilters"
                            class="px-3 py-2 rounded-lg text-xs font-medium text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                        Reset
                    </button>
                @endif
            </div>

            <!-- Search & Download -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 sm:w-64">
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Cari Transaksi"
                           class="w-full rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-50 focus:bg-white pl-4 pr-10 py-2 text-sm text-slate-800 placeholder-slate-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                    <span class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </span>
                </div>

                <!-- Download File Button -->
                <button type="button"
                        wire:click="downloadCsv"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-slate-200 hover:bg-indigo-600 hover:text-white text-slate-800 text-sm font-medium transition cursor-pointer disabled:opacity-60">
                    <span>Download File</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75v6.75m0 0l-3-3m3 3l3-3m-8.25 6a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- ================= TRANSACTIONS TABLE ================= -->
        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 font-semibold">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">No</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Nama Customer</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Nomor Telepon</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Device</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Teknisi</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status Pembayaran</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Tanggal Transaksi</th>
                        <th scope="col" class="px-4 py-3 text-right whitespace-nowrap">Harga Akhir</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($transactions as $item)
                        @php
                            $statusText = $item->status->nama_status ?? '-';
                            $badgeClass = match(strtolower($statusText)) {
                                'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'in progress', 'proses service', 'setuju perbaikan' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'pengecekan', 'menunggu konfirmasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'cancel', 'cancle', 'batal' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                            $deviceLabel = trim(($item->device->merk->merk ?? '') . ' ' . ($item->device->model ?? '')) ?: '-';

                            $rawStatusPayment = $item->statusPayment?->status;
                            $statusPaymentText = $rawStatusPayment instanceof \BackedEnum
                                ? $rawStatusPayment->value
                                : (string) ($rawStatusPayment ?? '-');

                            $badgeClassPayment = match ($statusPaymentText) {
                                'Belum Dibayar' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'Lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3.5 text-center font-medium text-slate-700 whitespace-nowrap">
                                {{ $item->no_resi ?? $loop->iteration }}
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-900">
                                {{ $item->nama_customers ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                {{ $item->nomor_telpon ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">
                                {{ $deviceLabel }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 whitespace-nowrap">
                                {{ $item->teknisi->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                             <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClassPayment }}">
                                    {{ $statusPaymentText }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_order ? \Carbon\Carbon::parse($item->tanggal_order)->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold text-slate-900 whitespace-nowrap">
                                Rp. {{ number_format((int) ($item->harga_akhir ?? 0), 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">
                                Belum ada data transaksi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ================= PAGINATION ================= -->
        @if ($transactions->hasPages())
            <div class="mt-5">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</x-filament-panels::page>
