<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SudahRusak - Servis Elektronik & Lacak Service</title>

        <link rel="icon" type="image/x-icon" href="{{asset('favicon_io/favicon.ico')}}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="{{ asset('js/qrcode.min.js') }}"></script>
        <!-- Leaflet Interactive Map (In-DOM, avoids cross-origin iframe clipping in responsive mode) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" crossorigin="" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js" crossorigin=""></script>
        @if(config('services.midtrans.client_key'))
            <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                    data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        @endif
    </head>
    <body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col w-full overflow-x-clip">

        <!-- ================= NAVBAR ================= -->
        <header class="w-full bg-white/95 backdrop-blur border-b border-indigo-100 py-3 sm:py-3.5 px-4 sm:px-6 lg:px-12 sticky top-0 z-50 shadow-sm transition-all">
            <div class="max-w-6xl mx-auto flex flex-wrap sm:flex-nowrap items-center justify-between gap-y-2">
                <!-- Brand -->
                <a href="{{ route('customer.index') }}" class="text-lg sm:text-2xl font-extrabold tracking-tight text-indigo-600 hover:text-indigo-700 transition shrink-0">
                    SudahRusak
                </a>

                <!-- Login Action (Top-right on mobile, far-right on sm+) -->
                <div class="flex items-center sm:order-3 shrink-0">
                    <a href="{{ route('login') }}"
                       class="bg-indigo-500 hover:bg-indigo-600 active:bg-indigo-700 text-white px-4 sm:px-5 py-1.5 rounded-full text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition whitespace-nowrap">
                        Masuk
                    </a>
                </div>

                <!-- Nav Menu (Second row on mobile, inline before Login on sm+) -->
                <nav class="w-full sm:w-auto order-3 sm:order-2 sm:ml-auto sm:mr-2 flex flex-wrap items-center justify-around sm:justify-end gap-1 lg:gap-2 pt-2 sm:pt-0 border-t border-indigo-100/80 sm:border-t-0 text-xs sm:text-sm font-medium">
                    <a href="#beranda"
                       class="text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 px-2.5 lg:px-3.5 py-1 sm:py-1.5 rounded-full transition whitespace-nowrap">
                        Beranda
                    </a>
                    <a href="#tentang-kami"
                       class="text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 px-2.5 lg:px-3.5 py-1 sm:py-1.5 rounded-full transition whitespace-nowrap">
                        Tentang Kami
                    </a>
                    <a href="#kontak-kami"
                       class="text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 px-2.5 lg:px-3.5 py-1 sm:py-1.5 rounded-full transition whitespace-nowrap">
                        Kontak Kami
                    </a>
                </nav>
            </div>
        </header>

        <!-- ================= HERO SECTION ================= -->
        <section id="beranda" class="w-full bg-gradient-to-b from-indigo-50/80 via-indigo-50/30 to-slate-50 py-12 sm:py-20 px-4 sm:px-6 text-center border-b border-indigo-100/60">
            <div class="max-w-4xl mx-auto">
                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3.5 py-1 rounded-full uppercase tracking-wider mb-4 border border-indigo-200/60">
                    Layanan Servis Terpercaya
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3 tracking-tight">
                    Selamat Datang
                </h1>
                <p class="text-base sm:text-lg text-slate-600 max-w-xl mx-auto font-normal leading-relaxed">
                    Pantau perkembangan servis laptop dan smartphone Anda secara real-time, transparan, dan mudah cukup dengan nomor resi.
                </p>
            </div>
        </section>

        <!-- ================= LACAK SERVICE SECTION ================= -->
        <section id="lacak-service" class="w-full py-12 sm:py-16 px-4 sm:px-6">
            <div class="max-w-5xl mx-auto">

                <!-- Section Heading -->
                <div class="text-center mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                        Lacak Servis
                    </h2>
                    <div class="w-16 h-1 bg-indigo-500 rounded-full mx-auto mt-2"></div>
                </div>

                <!-- Search Bar Form (Balanced, full-height button, no SVG icons) -->
                <form method="GET" action="{{ route('customer.index') }}#lacak-service" class="max-w-2xl mx-auto mb-8">
                    <div class="bg-white p-1.5 rounded-xl border border-indigo-200 shadow-sm focus-within:ring-4 focus-within:ring-indigo-100 focus-within:border-indigo-500 transition-all flex flex-col sm:flex-row items-stretch gap-2">
                        <input type="text"
                               name="resi"
                               value="{{ old('resi', $resi) }}"
                               placeholder="Masukkan Nomor Resi Pesanan..."
                               required
                               class="w-full min-w-0 flex-1 bg-transparent text-slate-900 placeholder-slate-400 px-4 py-2.5 border-none focus:outline-none focus:ring-0 text-sm sm:text-base" />
                        @if(filled($resi))
                            <a href="{{ route('customer.index') }}#lacak-service"
                               class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium flex items-center justify-center transition">
                                Reset
                            </a>
                        @endif
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition cursor-pointer shrink-0">
                            Lacak Pesanan
                        </button>
                    </div>

                    <!-- Quick suggestions loaded dynamically from orders table -->
                    {{-- @if($sampleOrders->isNotEmpty())
                        <div class="mt-3 text-center text-xs text-slate-500 flex flex-wrap items-center justify-center gap-1.5">
                            <span>Contoh nomor resi pesanan:</span>
                            @foreach($sampleOrders as $sample)
                                <a href="{{ route('customer.index', ['resi' => $sample->no_resi]) }}#lacak-service"
                                   class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200/70 px-2.5 py-0.5 rounded font-semibold transition">
                                    #{{ $sample->no_resi }}
                                </a>
                            @endforeach
                        </div>
                    @endif --}}
                </form>

                <!-- Feedback Notifications (No icons) -->
                @if(session('success'))
                    <div class="max-w-2xl mx-auto mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl text-center font-medium shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="max-w-2xl mx-auto mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-xl text-center font-medium shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if($error)
                    <div class="max-w-2xl mx-auto mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-xl text-center font-medium shadow-sm">
                        {{ $error }}
                    </div>
                @endif

                <!-- ================= CARD HASIL LACAK PESANAN ================= -->
                @if($order)
                    @php
                        $statusBadgeText = $order->status?->nama_status ?? 'Menunggu Konfirmasi';
                        $statusBadgeClass = match (strtolower($statusBadgeText)) {
                            'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'dibatalkan' => 'bg-rose-100 text-rose-800 border-rose-200',
                            'proses service' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                        };

                        $currentConfValue = $order->statusConfirmation?->status?->value ?? 'Menunggu Konfirmasi';
                        $selectedConfirmOption = match ($currentConfValue) {
                            'Dilanjutkan' => 'Setuju Perbaikan',
                            'Dibatakalkan', 'Dibatalkan' => 'Batalkan Perbaikan',
                            default => 'Menunggu Konfirmasi',
                        };

                        $currentShippingName = $order->ShippingType?->nama_tipe_pengiriman ?? 'Diantar';
                        $isDiambilSelected = in_array(strtolower($currentShippingName), ['diambil', 'ambil sendiri'], true);
                    @endphp

                    <div class="bg-gradient-to-br from-indigo-50/90 via-white to-slate-50 rounded-2xl p-4 sm:p-8 lg:p-10 shadow-lg border border-indigo-100">

                        <!-- Heading Nomor Pesanan & Status Badge -->
                        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                                    PESANAN <span class="text-indigo-600 font-extrabold break-all sm:break-normal">#{{ $order->no_resi }}</span>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    Tanggal Order: {{ $order->tanggal_order ? $order->tanggal_order->format('d M Y') : '-' }}
                                </p>
                            </div>
                            <span class="inline-block self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $statusBadgeClass }}">
                                {{ $statusBadgeText }}
                            </span>
                        </div>

                        <!-- Stepper Progress Bar (Numbered nodes 1-4, clickable, zero SVG icons) -->
                        <div class="relative mb-8 px-3 sm:px-10">
                            @php
                                $lineWidthPercent = match($tahap) {
                                    1 => '0%',
                                    2 => '33%',
                                    3 => '66%',
                                    4 => '100%',
                                    default => '0%'
                                };
                                $lineBarClass = $isCancelled ? 'bg-rose-500' : 'bg-indigo-500';
                            @endphp
                            <!-- Background & active track -->
                            <div class="absolute top-4 left-7 right-7 sm:left-14 sm:right-14 h-2 bg-slate-200 rounded-full overflow-hidden z-0">
                                <div class="h-full {{ $lineBarClass }} rounded-full transition-all duration-500"
                                     style="width: {{ $lineWidthPercent }};"></div>
                            </div>

                            <!-- 4 Clickable Step Indicator Nodes -->
                            <div class="relative z-10 flex justify-between items-center">
                                @for($i = 1; $i <= 4; $i++)
                                    @php
                                        $isReached = $i <= $tahap;
                                        $nodeColor = $isReached
                                            ? ($isCancelled && $i == 2 ? 'bg-rose-600 text-white shadow-md' : 'bg-indigo-600 text-white shadow-md shadow-indigo-200')
                                            : 'bg-slate-200 text-slate-600';
                                    @endphp
                                    <button type="button"
                                            data-step-circle="{{ $i }}"
                                            onclick="switchOrderTab({{ $i }})"
                                            class="w-9 h-9 rounded-full {{ $nodeColor }} {{ $i == $tahap ? 'ring-4 ring-indigo-200' : '' }} border-2 border-white flex items-center justify-center text-xs font-extrabold transition cursor-pointer">
                                        {{ $i }}
                                    </button>
                                @endfor
                            </div>
                        </div>

                        <!-- 4 Clickable Folder-Style Step Tabs (Zero Icons / Zero Emojis) -->
                        @php
                            $tabLabels = [
                                1 => '1. Pesanan Dibuat',
                                2 => '2. Pengecekan Perangkat',
                                3 => '3. Perbaikan Perangkat',
                                4 => '4. Perbaikan Selesai',
                            ];
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center mb-2 sm:mb-0">
                            @foreach($tabLabels as $stepNum => $label)
                                <button type="button"
                                        data-tab-btn="{{ $stepNum }}"
                                        onclick="switchOrderTab({{ $stepNum }})"
                                        class="py-3 sm:py-3.5 px-2 sm:px-3 flex items-center justify-center rounded-xl sm:rounded-b-none sm:rounded-t-xl text-[11px] sm:text-sm transition-all cursor-pointer {{ $tahap == $stepNum ? 'bg-white shadow-sm text-indigo-900 font-bold border-t-2 border-indigo-500' : 'bg-indigo-100/40 hover:bg-white/70 text-slate-600 hover:text-indigo-700 font-medium' }}">
                                    <span class="leading-tight">{{ $label }}</span>
                                </button>
                            @endforeach
                        </div>

                        <!-- ================= WHITE DETAIL CONTENT CARD (4 INTERACTIVE PANELS) ================= -->
                        <div class="bg-white rounded-xl sm:rounded-tl-none p-4 sm:p-8 shadow-sm border border-indigo-50">

                            <!-- ============== PANEL 1: PESANAN DIBUAT ============== -->
                            <div data-tab-panel="1" class="{{ $tahap == 1 ? '' : 'hidden' }}">
                                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 border-b-2 border-indigo-500 inline-block pb-1">
                                        Detail Pesanan Dibuat
                                    </h4>
                                    <span class="text-xs font-medium text-slate-500 shrink-0">Tahap 1 dari 4</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10">
                                    <div class="space-y-3.5">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Nomor Resi</label>
                                            <input type="text" readonly value="#{{ $order->no_resi }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-indigo-700 font-bold focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Tanggal Order</label>
                                            <input type="text" readonly value="{{ $order->tanggal_order ? $order->tanggal_order->format('d M Y') : '-' }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Nama Customer</label>
                                            <input type="text" readonly value="{{ $order->nama_customers }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Nomor Telepon</label>
                                            <input type="text" readonly value="{{ $order->nomor_telpon }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                    </div>

                                    <div class="space-y-3.5">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Perangkat</label>
                                            <input type="text" readonly value="{{ $deviceLabel }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Opsi Pengiriman</label>
                                            <input type="text" readonly value="{{ $currentShippingName }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0 pt-1">Alamat Pelanggan</label>
                                            <textarea readonly rows="2"
                                                      class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium leading-relaxed resize-none focus:ring-0 cursor-default">{{ $order->alamat }}</textarea>
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0 pt-1">Keluhan Awal</label>
                                            <textarea readonly rows="2"
                                                      class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium leading-relaxed resize-none focus:ring-0 cursor-default">{{ $order->keluhan }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ============== PANEL 2: PENGECEKAN PERANGKAT ============== -->
                            <div data-tab-panel="2" class="{{ $tahap == 2 ? '' : 'hidden' }}">
                                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 border-b-2 border-indigo-500 inline-block pb-1">
                                        Hasil Pengecekan & Konfirmasi Pelanggan
                                    </h4>
                                    <span class="text-xs font-medium text-slate-500 shrink-0">Tahap 2 dari 4</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10">
                                    <!-- Left Column: Diagnosis Info -->
                                    <div class="space-y-3.5">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Nama Customer</label>
                                            <input type="text" readonly value="{{ $order->nama_customers }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>

                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Jenis Perangkat</label>
                                            <input type="text" readonly value="{{ $deviceLabel }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>

                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Teknisi Pemeriksa</label>
                                            <input type="text" readonly value="{{ $order->teknisi?->nama ?? 'Menunggu Penugasan Teknisi' }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>

                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Keluhan</label>
                                            <input type="text" readonly value="{{ $order->keluhan }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>

                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0 pt-1">Masalah Ditemukan</label>
                                            <textarea readonly rows="3"
                                                      class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium leading-relaxed resize-none focus:ring-0 cursor-default">{{ $order->masalah_ditemukan ?: 'Perangkat sedang dalam antrian pengecekan teknisi.' }}</textarea>
                                        </div>

                                        @if($matchedPrice)
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                                <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">Acuan Harga Master</label>
                                                <input type="text" readonly
                                                       value="{{ $matchedPrice->deskripsi }} - Rp {{ number_format($matchedPrice->nominal_harga, 0, ',', '.') }}"
                                                       class="w-full bg-indigo-50/70 border border-indigo-200/70 rounded-lg px-3.5 py-2 text-xs text-indigo-800 font-semibold focus:ring-0 cursor-default" />
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Right Column: Interactive Confirmation Form -->
                                    <div>
                                        <form method="POST" action="{{ route('customer.update', $order->id_order) }}" class="space-y-4">
                                            @csrf

                                            <!-- Status Konfirmasi -->
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                                <label for="status_perbaikan" class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">
                                                    Status Konfirmasi
                                                </label>
                                                <div class="w-full">
                                                    <select id="status_perbaikan"
                                                            name="status_perbaikan"
                                                            {{ $isCompleted ? 'disabled' : '' }}
                                                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition cursor-pointer disabled:bg-slate-100 disabled:cursor-not-allowed">
                                                        <option value="Menunggu Konfirmasi" {{ $selectedConfirmOption === 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                                            Menunggu Konfirmasi
                                                        </option>
                                                        <option value="Setuju Perbaikan" {{ $selectedConfirmOption === 'Setuju Perbaikan' ? 'selected' : '' }}>
                                                            Setuju Perbaikan
                                                        </option>
                                                        <option value="Batalkan Perbaikan" {{ $selectedConfirmOption === 'Batalkan Perbaikan' ? 'selected' : '' }}>
                                                            Batalkan Perbaikan
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Pengantaran -->
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                                <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">
                                                    Pengantaran
                                                </label>
                                                <div class="w-full flex flex-wrap items-center gap-x-6 gap-y-2">
                                                    <label class="inline-flex items-center text-xs font-normal text-slate-800 cursor-pointer">
                                                        <input type="radio"
                                                               name="pengantaran"
                                                               value="Diantar"
                                                               {{ !$isDiambilSelected ? 'checked' : '' }}
                                                               {{ $isCompleted ? 'disabled' : '' }}
                                                               class="mr-2 text-indigo-600 focus:ring-indigo-500 rounded" />
                                                        Diantar
                                                    </label>
                                                    <label class="inline-flex items-center text-xs font-normal text-slate-800 cursor-pointer">
                                                        <input type="radio"
                                                               name="pengantaran"
                                                               value="Ambil Sendiri"
                                                               {{ $isDiambilSelected ? 'checked' : '' }}
                                                               {{ $isCompleted ? 'disabled' : '' }}
                                                               class="mr-2 text-indigo-600 focus:ring-indigo-500 rounded" />
                                                        Ambil Sendiri
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Estimasi Biaya (Dynamic based on Harga Master & cancellation choice) -->
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                                <label class="text-xs font-semibold text-slate-700 sm:w-36 shrink-0">
                                                    Estimasi Biaya
                                                </label>
                                                <div class="w-full">
                                                    @php
                                                        $initialDisplayCost = $isCancelled
                                                            ? 'Rp ' . number_format($biayaKonsul, 0, ',', '.') . ' (Biaya Konsultasi - Harga Master)'
                                                            : ($estimasiBiaya > 0
                                                                ? 'Rp ' . number_format($estimasiBiaya, 0, ',', '.')
                                                                : 'Menunggu Estimasi Teknisi');
                                                    @endphp
                                                    <input id="biaya_display"
                                                           type="text"
                                                           readonly
                                                           value="{{ $initialDisplayCost }}"
                                                           class="w-full bg-indigo-50/80 border border-indigo-200/70 rounded-lg px-3 py-2 text-xs text-indigo-700 font-bold focus:ring-0 cursor-default" />
                                                    <p id="note_batal" class="text-[11px] text-rose-600 mt-1 font-medium {{ $isCancelled ? '' : 'hidden' }}">
                                                        *Jika dibatalkan, dikenakan biaya konsultasi sesuai Harga Master sebesar Rp {{ number_format($biayaKonsul, 0, ',', '.') }}.
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Tombol Simpan / Info Selesai -->
                                            <div class="pt-2 flex flex-wrap items-center justify-end gap-2">
                                                @if($isCancelled)
                                                    <button type="button"
                                                            onclick="switchOrderTab(4)"
                                                            class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-4 py-2 rounded-lg text-xs font-semibold transition cursor-pointer">
                                                        Lanjut ke Pembayaran Biaya Konsultasi
                                                    </button>
                                                @endif

                                                @if($isCompleted)
                                                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-2 rounded-lg">
                                                        Pesanan telah selesai dikerjakan.
                                                    </span>
                                                @else
                                                    <button type="submit"
                                                            class="bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white px-7 py-2 rounded-lg text-xs font-semibold shadow-sm hover:shadow-indigo-200 transition-all cursor-pointer">
                                                        Simpan
                                                    </button>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- ============== PANEL 3: PERBAIKAN PERANGKAT ============== -->
                            <div data-tab-panel="3" class="{{ $tahap == 3 ? '' : 'hidden' }}">
                                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 border-b-2 border-indigo-500 inline-block pb-1">
                                        Status Pengerjaan Perbaikan
                                    </h4>
                                    <span class="text-xs font-medium text-slate-500 shrink-0">Tahap 3 dari 4</span>
                                </div>

                                @php
                                    if ($isCancelled) {
                                        $pengerjaanNotice = 'Perbaikan dibatalkan atas konfirmasi pelanggan.';
                                        $pengerjaanNoticeClass = 'bg-rose-50 border-rose-200 text-rose-800';
                                    } elseif ($tahap < 3) {
                                        $pengerjaanNotice = 'Menunggu proses pengecekan dan persetujuan pelanggan selesai.';
                                        $pengerjaanNoticeClass = 'bg-amber-50 border-amber-200 text-amber-800';
                                    } elseif ($tahap == 3) {
                                        $pengerjaanNotice = 'Perangkat sedang dalam proses pengerjaan oleh teknisi.';
                                        $pengerjaanNoticeClass = 'bg-indigo-50 border-indigo-200 text-indigo-800';
                                    } else {
                                        $pengerjaanNotice = 'Proses perbaikan perangkat telah selesai dikerjakan.';
                                        $pengerjaanNoticeClass = 'bg-emerald-50 border-emerald-200 text-emerald-800';
                                    }
                                @endphp

                                <div class="mb-6 p-4 rounded-xl border text-xs sm:text-sm font-semibold {{ $pengerjaanNoticeClass }}">
                                    Tahap Pengerjaan: {{ $pengerjaanNotice }}
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10">
                                    <div class="space-y-3.5">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0">Teknisi Penanggung Jawab</label>
                                            <input type="text" readonly value="{{ $order->teknisi?->nama ?? 'Belum Ditugaskan' }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0">Perangkat</label>
                                            <input type="text" readonly value="{{ $deviceLabel }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0 pt-1">Tindakan & Diagnosa Teknisi</label>
                                            <textarea readonly rows="3"
                                                      class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium leading-relaxed resize-none focus:ring-0 cursor-default">{{ $order->masalah_ditemukan ?: 'Belum ada catatan diagnosa atau tindakan perbaikan.' }}</textarea>
                                        </div>
                                    </div>

                                    <div class="space-y-3.5">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0">Status Persetujuan</label>
                                            <input type="text" readonly value="{{ $selectedConfirmOption }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0">Metode Pengiriman</label>
                                            <input type="text" readonly value="{{ $currentShippingName }}"
                                                   class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-900 font-medium focus:ring-0 cursor-default" />
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-3">
                                            <label class="text-xs font-semibold text-slate-700 sm:w-40 shrink-0">Biaya Disepakati</label>
                                            <input type="text" readonly
                                                   value="{{ $estimasiBiaya > 0 ? 'Rp ' . number_format($estimasiBiaya, 0, ',', '.') : 'Menunggu Penetapan Biaya' }}"
                                                   class="w-full bg-indigo-50/80 border border-indigo-200/70 rounded-lg px-3.5 py-2 text-xs text-indigo-700 font-bold focus:ring-0 cursor-default" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ============== PANEL 4: PERBAIKAN SELESAI & PEMBAYARAN QR ============== -->
                            <div data-tab-panel="4" class="{{ $tahap == 4 ? '' : 'hidden' }}">
                                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 border-b-2 border-indigo-500 inline-block pb-1">
                                        Penyelesaian Servis & Pembayaran QR
                                    </h4>
                                    <span class="text-xs font-medium text-slate-500 shrink-0">Tahap 4 dari 4</span>
                                </div>

                                @php
                                    $statusTagihanLabel = $isCancelled
                                        ? 'Tagihan Biaya Konsultasi (Dibatalkan)'
                                        : ($isCompleted ? 'Siap Dibayar / Selesai' : 'Estimasi Tagihan Berjalan');
                                    $layananDefaultLabel = $matchedPrice?->deskripsi
                                        ?? ($isCancelled ? 'Biaya Konsultasi & Pengecekan' : ($order->masalah_ditemukan ?: $order->keluhan));
                                @endphp

                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                                    <!-- Left Column: Rincian Tagihan & Referensi Harga Master -->
                                    <div class="space-y-5">
                                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 space-y-3">
                                            <h5 class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                                Rincian Tagihan
                                            </h5>
                                            <div class="flex justify-between items-center text-xs border-b border-slate-200/70 pb-2">
                                                <span class="text-slate-600 font-medium">Status Tagihan</span>
                                                <span class="font-bold text-slate-900">{{ $statusTagihanLabel }}</span>
                                            </div>
                                            <div class="flex justify-between items-start gap-4 text-xs border-b border-slate-200/70 pb-2">
                                                <span class="text-slate-600 font-medium shrink-0">Kategori Layanan / Diagnosa</span>
                                                <span id="invoice_service_label" class="font-semibold text-slate-800 text-right">{{ $layananDefaultLabel }}</span>
                                            </div>
                                            <div class="flex justify-between items-center text-sm pt-1">
                                                <span class="text-slate-700 font-bold">Total Tagihan</span>
                                                <span id="invoice_total_label" class="font-extrabold text-indigo-600 text-base">
                                                    Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>

                                        @if($estimasiBiaya == 0 && $masterPrices->isNotEmpty())
                                            <div class="bg-indigo-50/70 rounded-xl p-4 border border-indigo-200/80 space-y-2">
                                                <label for="master_price_selector" class="block text-xs font-bold text-indigo-900">
                                                    Pilih Referensi Layanan Harga Master untuk Simulasi Tagihan QR
                                                </label>
                                                <select id="master_price_selector"
                                                        class="w-full bg-white border border-indigo-200 rounded-lg px-3 py-2 text-xs text-slate-900 font-medium focus:outline-none focus:border-indigo-500">
                                                    @foreach($masterPrices as $mp)
                                                        <option value="{{ (int) $mp->nominal_harga }}" data-desc="{{ $mp->deskripsi }}">
                                                            {{ $mp->deskripsi }} — Rp {{ number_format($mp->nominal_harga, 0, ',', '.') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <p class="text-[11px] text-indigo-700">
                                                    Nominal pesanan belum ditetapkan teknisi. Anda dapat memilih referensi dari Harga Master untuk membuat kode QR.
                                                </p>
                                            </div>
                                        @endif

                                        <!-- Compact Tabel Referensi Harga Master -->
                                        @if($masterPrices->isNotEmpty())
                                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                                                <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                                    <h5 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                                                        Tabel Referensi Harga Master
                                                    </h5>
                                                    <span class="text-[11px] text-slate-500">{{ $masterPrices->count() }} Layanan</span>
                                                </div>
                                                <div class="divide-y divide-slate-100 max-h-52 overflow-y-auto">
                                                    @foreach($masterPrices as $mp)
                                                        @php
                                                            $isMatchedRow = $matchedPrice && $matchedPrice->id_price === $mp->id_price;
                                                        @endphp
                                                        <div class="px-4 py-2 flex items-center justify-between text-xs {{ $isMatchedRow ? 'bg-indigo-50 font-bold text-indigo-900' : 'text-slate-700' }}">
                                                            <span class="pr-3">
                                                                {{ $mp->deskripsi }}
                                                                @if($isMatchedRow)
                                                                    <span class="ml-1.5 inline-block bg-indigo-600 text-white text-[10px] px-1.5 py-0.5 rounded font-semibold">Sesuai Pesanan</span>
                                                                @endif
                                                            </span>
                                                            <span class="shrink-0 font-semibold {{ $isMatchedRow ? 'text-indigo-700' : 'text-slate-900' }}">
                                                                Rp {{ number_format($mp->nominal_harga, 0, ',', '.') }}
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Right Column: Midtrans QRIS Payment Box (Auto-disappear on expiry, zero page reload) -->
                                    <div class="bg-gradient-to-b from-indigo-50/60 to-white rounded-2xl p-4 sm:p-6 border border-indigo-200 text-center space-y-4">
                                        <div>
                                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                                Pembayaran Midtrans QRIS
                                            </span>
                                            <p class="text-xs text-slate-500 mt-1">Total Bayar</p>
                                            <p id="qr_amount_label" class="text-2xl font-extrabold text-slate-900 mt-0.5">
                                                Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-center gap-2">
                                            <button type="button"
                                                    id="btn_pay_snap"
                                                    class="bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 disabled:bg-indigo-300 disabled:cursor-not-allowed text-white px-5 py-2.5 rounded-lg text-xs font-semibold shadow-sm transition cursor-pointer">
                                                Bayar via Popup Midtrans
                                            </button>
                                            {{-- <button type="button"
                                                    id="btn_generate_qr"
                                                    class="bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-300 disabled:opacity-50 disabled:cursor-not-allowed px-4 py-2.5 rounded-lg text-xs font-semibold shadow-sm transition cursor-pointer">
                                                Generate QRIS Midtrans
                                            </button> --}}
                                            <button type="button"
                                                    id="btn_download_qr"
                                                    class="hidden bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                                                Unduh QR (SVG)
                                            </button>
                                        </div>

                                        <!-- State 1: Idle -->
                                        {{-- <div id="qr_idle_box"
                                             class="bg-white/80 p-4 sm:p-6 rounded-xl border border-dashed border-indigo-200 min-h-[210px] flex items-center justify-center ">

                                        <!-- State 2: Active Scannable Midtrans QRIS -->
                                            <div class="flex flex-col items-center gap-1">
                                                <span id="qr_provider_label" class="text-[11px] font-bold uppercase tracking-wider text-indigo-700"></span>
                                                <span id="qr_order_id_label" class="text-[11px] text-slate-500 font-mono break-all"></span>
                                            </div>

                                            <div class="flex justify-center">
                                                <span id="qr_timer_badge"
                                                      class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                                    Masa Berlaku QR: 02:00
                                                </span>
                                            </div>

                                            <div id="qr_code_box"
                                                 class="bg-white p-3 sm:p-4 rounded-xl border border-slate-200 inline-flex items-center justify-center w-full max-w-[220px] min-h-[180px] sm:min-h-[220px] mx-auto shadow-sm">
                                            </div>

                                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                                Scan QRIS Midtrans di atas sebelum masa berlaku berakhir.
                                            </p>
                                        </div> --}}

                                        <!-- State 3: Expired (QR hidden automatically without refreshing the page) -->
                                        <div id="qr_expired_box"
                                             class="hidden bg-amber-50 p-4 sm:p-6 rounded-xl border border-amber-200 min-h-[180px] flex flex-col items-center justify-center space-y-2">
                                            <p class="text-xs font-bold text-amber-900">
                                                Kode QRIS Disembunyikan
                                            </p>
                                            <p class="text-xs text-amber-800 max-w-[250px] leading-relaxed">
                                                Masa berlaku QR Code telah habis dan kode QR disembunyikan otomatis. Silakan klik "Generate Ulang QRIS Midtrans" untuk membuat kode QR baru.
                                            </p>
                                        </div>

                                        <!-- State 4: Paid (Struk Pembayaran Resmi) -->
                                        <div id="qr_paid_box"
                                             class="hidden bg-emerald-50/70 p-4 sm:p-5 rounded-xl border border-emerald-200 text-left space-y-3">
                                            <div class="text-center border-b border-emerald-200 pb-3">
                                                <p class="text-xs font-extrabold text-emerald-800 uppercase tracking-wider">
                                                    Struk Pembayaran SudahRusak
                                                </p>
                                                <p class="text-[11px] text-emerald-700 mt-0.5">
                                                    Pembayaran Midtrans Berhasil Diterima (LUNAS)
                                                </p>
                                            </div>
                                            <div class="space-y-1.5 text-xs">
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">No. Resi</span>
                                                    <span id="struk_resi" class="font-bold text-slate-900 text-right break-all">#{{ $order->no_resi }}</span>
                                                </div>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">ID Transaksi</span>
                                                    <span id="struk_order_id" class="font-mono font-semibold text-slate-900 text-right break-all">-</span>
                                                </div>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">Customer</span>
                                                    <span class="font-semibold text-slate-900 text-right">{{ $order->nama_customers }}</span>
                                                </div>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">Perangkat</span>
                                                    <span class="font-semibold text-slate-900 text-right">{{ $deviceLabel }}</span>
                                                </div>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">Layanan</span>
                                                    <span id="struk_layanan" class="font-semibold text-slate-900 text-right">-</span>
                                                </div>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-slate-600 shrink-0">Waktu Bayar</span>
                                                    <span id="struk_waktu" class="font-semibold text-slate-900 text-right">-</span>
                                                </div>
                                                <div class="flex justify-between gap-2 border-t border-emerald-200 pt-2 mt-2 text-sm">
                                                    <span class="font-bold text-emerald-900">Total Dibayar</span>
                                                    <span id="struk_total" class="font-extrabold text-emerald-700">-</span>
                                                </div>
                                            </div>
                                            <div class="pt-2 flex flex-wrap items-center justify-center gap-2">
                                                <button type="button"
                                                        id="btn_download_struk"
                                                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow-sm transition cursor-pointer">
                                                    Download Struk
                                                </button>
                                                <button type="button"
                                                        onclick="window.print()"
                                                        class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs font-semibold transition cursor-pointer">
                                                    Cetak Struk
                                                </button>
                                            </div>
                                        </div>

                                        <!-- State 5: Request / Connection Notice -->
                                        <div id="qr_error_box"
                                             class="hidden bg-rose-50 p-4 rounded-xl border border-rose-200 text-xs text-rose-800 font-medium">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= TENTANG KAMI SECTION ================= -->
        <section id="tentang-kami" class="w-full py-12 sm:py-16 px-4 sm:px-6 bg-slate-50/70 border-t border-slate-200/80">
            <div class="max-w-5xl mx-auto">
                <!-- Section Heading -->
                <div class="text-center mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                        Tentang Kami
                    </h2>
                    <div class="w-16 h-1 bg-indigo-500 rounded-full mx-auto mt-2"></div>
                </div>

                <!-- Two Box Layout: Foto Lokal & Tulisan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch mb-8">
                    <!-- Foto Box (Menggunakan Foto Lokal Laptop & Perangkat) -->
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm relative min-h-[240px] sm:min-h-[280px] flex flex-col">
                        <img src="{{ asset('images/customer/workshop-utama.jpg') }}"
                             alt="Servis Laptop dan Smartphone SudahRusak"
                             class="w-full h-full min-h-[240px] max-h-[320px] object-cover flex-1" />
                        <div class="bg-slate-900/90 text-white px-4 sm:px-5 py-3 text-xs font-medium flex flex-wrap items-center justify-between gap-1">
                            <span>Workshop SudahRusak</span>
                            <span class="text-indigo-300 font-semibold">Laptop & Smartphone</span>
                        </div>
                    </div>

                    <!-- Tulisan Box -->
                    <div class="bg-white rounded-2xl p-6 sm:p-8 flex flex-col justify-center border border-slate-200 shadow-sm">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-2">
                            Pusat Servis SudahRusak
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3">
                            SudahRusak adalah penyedia jasa perbaikan perangkat elektronik yang menangani berbagai kendala hardware dan software pada laptop, komputer desktop, printer, dan smartphone Anda.
                        </p>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Kami mengutamakan transparansi biaya sesuai standar Harga Master, jaminan garansi servis, serta sistem pelacakan status perbaikan secara mandiri melalui nomor resi.
                        </p>
                    </div>
                </div>

                <!-- Galeri Servis (Foto Lokal Laptop & HP, Tanpa Icon/Emojis) -->
                <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-slate-800 mb-4 tracking-wider uppercase text-xs">
                        Galeri Servis
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                        <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:border-indigo-300 transition shadow-sm flex flex-col">
                            <img src="{{ asset('images/customer/servis-laptop.jpg') }}"
                                 alt="Servis dan Perbaikan Laptop"
                                 class="w-full aspect-[4/3] object-cover" />
                            <div class="p-3 text-center">
                                <span class="text-xs font-semibold text-slate-800 block">Servis & Perbaikan Laptop</span>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:border-indigo-300 transition shadow-sm flex flex-col">
                            <img src="{{ asset('images/customer/servis-hp.jpg') }}"
                                 alt="Servis dan Perbaikan Smartphone"
                                 class="w-full aspect-[4/3] object-cover" />
                            <div class="p-3 text-center">
                                <span class="text-xs font-semibold text-slate-800 block">Servis & Perbaikan Smartphone</span>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:border-indigo-300 transition shadow-sm flex flex-col">
                            <img src="{{ asset('images/customer/komponen-laptop.jpg') }}"
                                 alt="Pengecekan Hardware Laptop"
                                 class="w-full aspect-[4/3] object-cover" />
                            <div class="p-3 text-center">
                                <span class="text-xs font-semibold text-slate-800 block">Pengecekan Hardware Laptop</span>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:border-indigo-300 transition shadow-sm flex flex-col">
                            <img src="{{ asset('images/customer/komponen-hp.jpg') }}"
                                 alt="Penggantian Layar dan Baterai HP"
                                 class="w-full aspect-[4/3] object-cover" />
                            <div class="p-3 text-center">
                                <span class="text-xs font-semibold text-slate-800 block">Penggantian Layar & Baterai HP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= TEMUKAN KAMI SECTION ================= -->
        <section id="temukan-kami" class="w-full py-12 sm:py-16 px-4 sm:px-6">
            <div class="max-w-5xl mx-auto">
                <!-- Section Heading -->
                <div class="text-center mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                        Temukan Kami
                    </h2>
                    <div class="w-16 h-1 bg-indigo-500 rounded-full mx-auto mt-2"></div>
                </div>

                <!-- Big Map Box (Interactive In-DOM Map - Fills 100% in all responsive/DPI viewports) -->
                <div class="relative isolate z-0 w-full h-72 sm:h-80 md:h-96 bg-slate-100 rounded-2xl overflow-hidden shadow-sm border border-slate-200">
                    <div id="workshop_map" class="relative z-10 w-full h-full"></div>
                    <a href="https://www.google.com/maps/place/Bekasi,+Jawa+Barat/@-6.2447952,106.992416,12z"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="absolute top-3 right-3 z-20 bg-white/95 hover:bg-white text-indigo-600 hover:text-indigo-700 border border-slate-200 shadow-sm px-3.5 py-1.5 rounded-lg text-xs font-semibold transition">
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= KONTAK KAMI SECTION ================= -->
        <section id="kontak-kami" class="w-full py-12 sm:py-16 px-4 sm:px-6 bg-gradient-to-b from-slate-50 to-indigo-50/50 border-t border-slate-200">
            <div class="max-w-5xl mx-auto">
                <!-- Section Heading -->
                <div class="text-center mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                        Kontak Kami
                    </h2>
                    <div class="w-16 h-1 bg-indigo-500 rounded-full mx-auto mt-2"></div>
                </div>

                <!-- Contact Info Cards (Clean Typography - Tanpa Icon Emojis) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <!-- WhatsApp / CS -->
                    <div class="bg-white rounded-2xl p-6 text-center shadow-sm border border-slate-200 hover:border-indigo-300 hover:shadow-md transition">
                        <h3 class="font-bold text-indigo-600 text-xs uppercase tracking-wider mb-1">
                            WhatsApp & Telepon
                        </h3>
                        <p class="text-xs text-slate-500 mb-3">Layanan Cepat Customer Service</p>
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-sm font-bold text-slate-900 hover:text-indigo-600 transition block">
                            +62 812-3456-7890
                        </a>
                    </div>

                    <!-- Email Support -->
                    <div class="bg-white rounded-2xl p-6 text-center shadow-sm border border-slate-200 hover:border-indigo-300 hover:shadow-md transition">
                        <h3 class="font-bold text-indigo-600 text-xs uppercase tracking-wider mb-1">
                            Email Resmi
                        </h3>
                        <p class="text-xs text-slate-500 mb-3">Konsultasi & Informasi</p>
                        <a href="mailto:support@sudahrusak.com" class="text-sm font-bold text-slate-900 hover:text-indigo-600 transition block break-all">
                            support@sudahrusak.com
                        </a>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="bg-white rounded-2xl p-6 text-center shadow-sm border border-slate-200 hover:border-indigo-300 hover:shadow-md transition">
                        <h3 class="font-bold text-indigo-600 text-xs uppercase tracking-wider mb-1">
                            Jam Operasional
                        </h3>
                        <p class="text-xs text-slate-500 mb-1">Senin - Sabtu</p>
                        <p class="text-sm font-bold text-slate-900">09:00 - 20:00 WIB</p>
                        <p class="text-[11px] text-slate-400 mt-1">Minggu & Hari Libur Tutup</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= FOOTER ================= -->
        <footer class="w-full bg-slate-900 text-slate-400 py-8 px-6 text-center text-xs border-t border-slate-800">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex items-center space-x-2">
                    <span class="text-base font-bold text-white tracking-tight">SudahRusak</span>
                    <span class="text-slate-600">|</span>
                    <span class="text-slate-400">Modul Customer</span>
                </div>
                <span class="text-slate-500">&copy; {{ date('Y') }} SudahRusak. All rights reserved.</span>
            </div>
        </footer>


        <!-- ================= DYNAMIC JAVASCRIPT LOGIC (TABS, BIAYA & QR) ================= -->
        <script>
            function switchOrderTab(stepNum) {
                const buttons = document.querySelectorAll('[data-tab-btn]');
                const panels = document.querySelectorAll('[data-tab-panel]');
                const circles = document.querySelectorAll('[data-step-circle]');

                buttons.forEach((btn) => {
                    const isActive = Number(btn.getAttribute('data-tab-btn')) === Number(stepNum);
                    if (isActive) {
                        btn.className = 'py-3 sm:py-3.5 px-2 sm:px-3 flex items-center justify-center rounded-xl sm:rounded-b-none sm:rounded-t-xl text-[11px] sm:text-sm transition-all cursor-pointer bg-white shadow-sm text-indigo-900 font-bold border-t-2 border-indigo-500';
                    } else {
                        btn.className = 'py-3 sm:py-3.5 px-2 sm:px-3 flex items-center justify-center rounded-xl sm:rounded-b-none sm:rounded-t-xl text-[11px] sm:text-sm transition-all cursor-pointer bg-indigo-100/40 hover:bg-white/70 text-slate-600 hover:text-indigo-700 font-medium';
                    }
                });

                panels.forEach((panel) => {
                    const isActive = Number(panel.getAttribute('data-tab-panel')) === Number(stepNum);
                    panel.classList.toggle('hidden', !isActive);
                });

                circles.forEach((circle) => {
                    const isSelected = Number(circle.getAttribute('data-step-circle')) === Number(stepNum);
                    circle.classList.toggle('ring-4', isSelected);
                    circle.classList.toggle('ring-indigo-200', isSelected);
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                const mapContainer = document.getElementById('workshop_map');
                if (mapContainer && typeof window.L !== 'undefined') {
                    const workshopLat = -6.2448;
                    const workshopLng = 106.9924;
                    const workshopMap = window.L.map(mapContainer, {
                        scrollWheelZoom: false,
                    }).setView([workshopLat, workshopLng], 13);

                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap',
                    }).addTo(workshopMap);

                    const workshopIcon = window.L.divIcon({
                        className: 'bg-transparent border-0',
                        html: '<div style="width:20px;height:20px;background:#4f46e5;border:3px solid #ffffff;border-radius:9999px;box-shadow:0 2px 8px rgba(79,70,229,0.55);"></div>',
                        iconSize: [20, 20],
                        iconAnchor: [10, 10],
                        popupAnchor: [0, -12],
                    });

                    window.L.marker([workshopLat, workshopLng], { icon: workshopIcon })
                        .addTo(workshopMap)
                        .bindPopup('<strong>Workshop SudahRusak</strong><br>Bekasi, Jawa Barat');

                    if (typeof ResizeObserver !== 'undefined') {
                        new ResizeObserver(function () {
                            workshopMap.invalidateSize();
                        }).observe(mapContainer);
                    }
                }

                const statusSelect = document.getElementById('status_perbaikan');
                const biayaDisplay = document.getElementById('biaya_display');
                const noteBatal = document.getElementById('note_batal');
                const masterPriceSelector = document.getElementById('master_price_selector');
                const qrAmountLabel = document.getElementById('qr_amount_label');
                const invoiceTotalLabel = document.getElementById('invoice_total_label');
                const invoiceServiceLabel = document.getElementById('invoice_service_label');
                const btnPaySnap = document.getElementById('btn_pay_snap');
                const btnGenerateQr = document.getElementById('btn_generate_qr');
                const btnDownloadQr = document.getElementById('btn_download_qr');
                const qrCodeBox = document.getElementById('qr_code_box');
                const qrIdleBox = document.getElementById('qr_idle_box');
                const qrActiveContainer = document.getElementById('qr_active_container');
                const qrExpiredBox = document.getElementById('qr_expired_box');
                const qrPaidBox = document.getElementById('qr_paid_box');
                const qrErrorBox = document.getElementById('qr_error_box');
                const qrProviderLabel = document.getElementById('qr_provider_label');
                const qrOrderIdLabel = document.getElementById('qr_order_id_label');
                const qrTimerBadge = document.getElementById('qr_timer_badge');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                @if($order)
                    const orderResi = @json($order->no_resi);
                    const midtransOrderId = @json($order->id_bayar_midtrans);
                    const paymentStatus = @json($paymentStatus);
                    const qrisCreateUrl = @json(route('customer.midtrans.qris', $order->id_order));
                    const snapCreateUrl = @json(route('customer.midtrans.snap', $order->id_order));
                    const qrisStatusBaseUrl = @json(url('/lacak-service/' . $order->id_order . '/midtrans-status'));
                    const biayaKonsul = {{ (int) $biayaKonsul }};
                    const repairBiayaNormal = {{ (int) $repairBiayaNormal }};
                    let currentNominal = {{ (int) $estimasiBiaya }};
                    let currentLayanan = @json($matchedPrice?->deskripsi ?? ($isCancelled ? 'Biaya Konsultasi & Pengecekan' : ($order->masalah_ditemukan ?: $order->keluhan)));
                    let lastSvgMarkup = '';
                    let activeMidtransOrderId = '';
                    let qrCountdownInterval = null;
                    let qrPollInterval = null;

                    if (currentNominal === 0 && masterPriceSelector && masterPriceSelector.options.length > 0) {
                        const firstOpt = masterPriceSelector.options[masterPriceSelector.selectedIndex];
                        currentNominal = Number(firstOpt.value || 0);
                        currentLayanan = firstOpt.getAttribute('data-desc') || currentLayanan;
                        if (qrAmountLabel) qrAmountLabel.textContent = 'Rp ' + currentNominal.toLocaleString('id-ID');
                        if (invoiceTotalLabel) invoiceTotalLabel.textContent = 'Rp ' + currentNominal.toLocaleString('id-ID');
                        if (invoiceServiceLabel) invoiceServiceLabel.textContent = currentLayanan;
                    }

                    if(paymentStatus == "Lunas"){
                        handleQrPaid(midtransOrderId)
                    }

                    function stopQrTimers() {
                        if (qrCountdownInterval) {
                            clearInterval(qrCountdownInterval);
                            qrCountdownInterval = null;
                        }
                        if (qrPollInterval) {
                            clearInterval(qrPollInterval);
                            qrPollInterval = null;
                        }
                    }

                    function formatCountdown(seconds) {
                        const safeSec = Math.max(0, Number(seconds) || 0);
                        const mins = String(Math.floor(safeSec / 60)).padStart(2, '0');
                        const secs = String(safeSec % 60).padStart(2, '0');
                        return mins + ':' + secs;
                    }

                    function updateTimerBadge(seconds) {
                        if (!qrTimerBadge) return;
                        qrTimerBadge.textContent = 'Masa Berlaku QR: ' + formatCountdown(seconds);

                        if (seconds <= 30) {
                            qrTimerBadge.className = 'inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200';
                        } else {
                            qrTimerBadge.className = 'inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200';
                        }
                    }

                    function handleQrExpired() {
                        stopQrTimers();
                        lastSvgMarkup = '';

                        if (qrCodeBox) qrCodeBox.innerHTML = '';
                        if (qrActiveContainer) qrActiveContainer.classList.add('hidden');
                        if (btnDownloadQr) btnDownloadQr.classList.add('hidden');
                        if (qrIdleBox) qrIdleBox.classList.add('hidden');
                        if (qrPaidBox) qrPaidBox.classList.add('hidden');
                        if (qrErrorBox) qrErrorBox.classList.add('hidden');
                        if (qrExpiredBox) qrExpiredBox.classList.remove('hidden');

                        if (btnGenerateQr) {
                            btnGenerateQr.disabled = false;
                            btnGenerateQr.textContent = 'Generate Ulang QRIS Midtrans';
                        }
                    }

                    function handleQrPaid(midtransOrderId) {
                        stopQrTimers();
                        lastSvgMarkup = '';

                        if (qrCodeBox) qrCodeBox.innerHTML = '';
                        if (qrActiveContainer) qrActiveContainer.classList.add('hidden');
                        if (btnDownloadQr) btnDownloadQr.classList.add('hidden');
                        if (btnGenerateQr) btnGenerateQr.classList.add('hidden');
                        if (btnPaySnap) btnPaySnap.classList.add('hidden');
                        if (qrIdleBox) qrIdleBox.classList.add('hidden');
                        if (qrExpiredBox) qrExpiredBox.classList.add('hidden');
                        if (qrErrorBox) qrErrorBox.classList.add('hidden');

                        const strukOrderId = document.getElementById('struk_order_id');
                        const strukLayanan = document.getElementById('struk_layanan');
                        const strukWaktu = document.getElementById('struk_waktu');
                        const strukTotal = document.getElementById('struk_total');

                        if (strukOrderId) strukOrderId.textContent = midtransOrderId || activeMidtransOrderId || '-';
                        if (strukLayanan) strukLayanan.textContent = currentLayanan || '-';
                        if (strukWaktu) strukWaktu.textContent = new Date().toLocaleString('id-ID');
                        if (strukTotal) strukTotal.textContent = 'Rp ' + Number(currentNominal).toLocaleString('id-ID');

                        if (qrPaidBox) qrPaidBox.classList.remove('hidden');
                    }

                    function resetQrToIdle() {
                        stopQrTimers();
                        lastSvgMarkup = '';

                        if (qrCodeBox) qrCodeBox.innerHTML = '';
                        if (qrActiveContainer) qrActiveContainer.classList.add('hidden');
                        if (btnDownloadQr) btnDownloadQr.classList.add('hidden');
                        if (qrExpiredBox) qrExpiredBox.classList.add('hidden');
                        if (qrPaidBox) qrPaidBox.classList.add('hidden');
                        if (qrErrorBox) qrErrorBox.classList.add('hidden');
                        if (qrIdleBox) qrIdleBox.classList.remove('hidden');

                        if (btnGenerateQr) {
                            btnGenerateQr.disabled = false;
                            btnGenerateQr.textContent = 'Generate QRIS Midtrans';
                        }
                    }

                    function updateBiayaPreview() {
                        if (!statusSelect || !biayaDisplay) return;

                        if (statusSelect.value === 'Batalkan Perbaikan') {
                            biayaDisplay.value = 'Rp ' + Number(biayaKonsul).toLocaleString('id-ID') + ' (Biaya Konsultasi - Harga Master)';
                            if (noteBatal) noteBatal.classList.remove('hidden');
                        } else if (repairBiayaNormal > 0) {
                            biayaDisplay.value = 'Rp ' + Number(repairBiayaNormal).toLocaleString('id-ID');
                            if (noteBatal) noteBatal.classList.add('hidden');
                        } else {
                            biayaDisplay.value = 'Menunggu Estimasi Teknisi';
                            if (noteBatal) noteBatal.classList.add('hidden');
                        }
                    }

                    if (statusSelect) {
                        statusSelect.addEventListener('change', updateBiayaPreview);
                    }

                    if (masterPriceSelector) {
                        masterPriceSelector.addEventListener('change', function () {
                            const selected = masterPriceSelector.options[masterPriceSelector.selectedIndex];
                            currentNominal = Number(selected.value || 0);
                            currentLayanan = selected.getAttribute('data-desc') || currentLayanan;

                            const formatted = 'Rp ' + currentNominal.toLocaleString('id-ID');
                            if (qrAmountLabel) qrAmountLabel.textContent = formatted;
                            if (invoiceTotalLabel) invoiceTotalLabel.textContent = formatted;
                            if (invoiceServiceLabel) invoiceServiceLabel.textContent = currentLayanan;

                            // Hide previous QR immediately if nominal changes so outdated QR is never shown
                            if (qrActiveContainer && !qrActiveContainer.classList.contains('hidden')) {
                                resetQrToIdle();
                            }
                        });
                    }

                    async function generateMidtransQr() {
                        if (!btnGenerateQr || !qrCodeBox) return;

                        stopQrTimers();
                        btnGenerateQr.disabled = true;
                        btnGenerateQr.textContent = 'Memproses Midtrans...';
                        if (qrErrorBox) qrErrorBox.classList.add('hidden');

                        try {
                            const response = await fetch(qrisCreateUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify({
                                    nominal_harga: currentNominal,
                                }),
                            });

                            const data = await response.json();

                            if (!response.ok || !data.success) {
                                throw new Error(data.message || 'Gagal membuat transaksi Midtrans QRIS.');
                            }

                            lastSvgMarkup = '';
                            qrCodeBox.innerHTML = '';

                            if (data.qr_string && typeof window.qrcode === 'function') {
                                const qr = window.qrcode(0, 'M');
                                qr.addData(data.qr_string);
                                qr.make();

                                qrCodeBox.innerHTML = qr.createSvgTag({ cellSize: 5, margin: 4, scalable: true });
                                const svgEl = qrCodeBox.querySelector('svg');
                                if (svgEl) {
                                    svgEl.setAttribute('width', '200');
                                    svgEl.setAttribute('height', '200');
                                    svgEl.classList.add('mx-auto', 'block', 'max-w-full', 'h-auto');
                                    lastSvgMarkup = qrCodeBox.innerHTML;
                                }
                            } else if (data.qr_image_url) {
                                const img = document.createElement('img');
                                img.src = data.qr_image_url;
                                img.alt = 'QRIS Midtrans';
                                img.width = 200;
                                img.height = 200;
                                img.className = 'mx-auto block rounded max-w-full h-auto';
                                qrCodeBox.appendChild(img);
                            }

                            if (qrProviderLabel) qrProviderLabel.textContent = data.provider || 'Midtrans QRIS';
                            activeMidtransOrderId = data.midtrans_order_id || '';
                            if (qrOrderIdLabel) qrOrderIdLabel.textContent = 'ID Transaksi: ' + (activeMidtransOrderId || '-');

                            if (qrIdleBox) qrIdleBox.classList.add('hidden');
                            if (qrExpiredBox) qrExpiredBox.classList.add('hidden');
                            if (qrPaidBox) qrPaidBox.classList.add('hidden');
                            if (qrErrorBox) qrErrorBox.classList.add('hidden');
                            if (qrActiveContainer) qrActiveContainer.classList.remove('hidden');

                            if (btnDownloadQr) {
                                btnDownloadQr.classList.toggle('hidden', lastSvgMarkup === '');
                            }

                            btnGenerateQr.disabled = false;
                            btnGenerateQr.textContent = 'Perbarui QRIS Midtrans';

                            let remainingSeconds = Number(data.expires_in_seconds || 120);
                            updateTimerBadge(remainingSeconds);

                            qrCountdownInterval = setInterval(function () {
                                remainingSeconds -= 1;
                                if (remainingSeconds <= 0) {
                                    handleQrExpired();
                                } else {
                                    updateTimerBadge(remainingSeconds);
                                }
                            }, 1000);

                            if (data.mode === 'midtrans_live' && data.midtrans_order_id) {
                                const statusUrl = qrisStatusBaseUrl + '/' + encodeURIComponent(data.midtrans_order_id);
                                qrPollInterval = setInterval(async function () {
                                    try {
                                        const stRes = await fetch(statusUrl, {
                                            headers: { 'Accept': 'application/json' },
                                        });
                                        if (!stRes.ok) return;
                                        const stData = await stRes.json();
                                        const statusVal = String(stData.transaction_status || '').toLowerCase();

                                        if (statusVal === 'settlement' || statusVal === 'capture') {
                                            handleQrPaid();
                                        } else if (statusVal === 'expire' || statusVal === 'cancel' || statusVal === 'deny') {
                                            handleQrExpired();
                                        }
                                    } catch (e) {
                                        // Ignore transient polling hiccup
                                    }
                                }, 5000);
                            }
                        } catch (err) {
                            btnGenerateQr.disabled = false;
                            btnGenerateQr.textContent = 'Generate QRIS Midtrans';
                            if (qrErrorBox) {
                                qrErrorBox.textContent = err.message || 'Terjadi kesalahan saat membuat kode QRIS Midtrans.';
                                qrErrorBox.classList.remove('hidden');
                            }
                        }
                    }

                    if (btnGenerateQr) {
                        btnGenerateQr.addEventListener('click', generateMidtransQr);
                    }

                    if (btnPaySnap) {
                        btnPaySnap.addEventListener('click', async function () {
                            stopQrTimers();
                            btnPaySnap.disabled = true;
                            btnPaySnap.textContent = 'Membuka Midtrans...';
                            if (qrErrorBox) qrErrorBox.classList.add('hidden');

                            try {
                                const response = await fetch(snapCreateUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                    },
                                    body: JSON.stringify({
                                        nominal_harga: currentNominal,
                                    }),
                                });

                                const data = await response.json();

                                if (!response.ok || !data.success || !data.snap_token) {
                                    throw new Error(data.message || 'Gagal membuat transaksi Midtrans Snap.');
                                }

                                btnPaySnap.disabled = false;
                                btnPaySnap.textContent = 'Bayar via Popup Midtrans';
                                activeMidtransOrderId = data.midtrans_order_id || '';

                                if (typeof window.snap !== 'undefined' && typeof window.snap.pay === 'function') {
                                    window.snap.pay(data.snap_token, {
                                        onSuccess: async function () {

                                            if (data.midtrans_order_id) {
                                                const statusUrl = qrisStatusBaseUrl + '/' + encodeURIComponent(data.midtrans_order_id);
                                                try {
                                                    const stRes = await fetch(statusUrl, {
                                                        headers: { 'Accept': 'application/json' },
                                                    });
                                                    if (!stRes.ok) return;
                                                    const stData = await stRes.json();
                                                } catch (e) {
                                                    // Ignore transient polling hiccup
                                                }
                                            }

                                            handleQrPaid(data.midtrans_order_id);
                                        },
                                        onPending: function () {
                                            if (qrIdleBox) qrIdleBox.classList.add('hidden');
                                            if (qrExpiredBox) qrExpiredBox.classList.add('hidden');
                                            if (qrErrorBox) {
                                                qrErrorBox.className = 'bg-amber-50 p-4 rounded-xl border border-amber-200 text-xs text-amber-800 font-medium';
                                                qrErrorBox.textContent = 'Pembayaran sedang menunggu penyelesaian (ID: ' + data.midtrans_order_id + ').';
                                                qrErrorBox.classList.remove('hidden');
                                            }
                                        },
                                        onError: function () {
                                            if (qrErrorBox) {
                                                qrErrorBox.className = 'bg-rose-50 p-4 rounded-xl border border-rose-200 text-xs text-rose-800 font-medium';
                                                qrErrorBox.textContent = 'Pembayaran Midtrans gagal diproses. Silakan coba lagi.';
                                                qrErrorBox.classList.remove('hidden');
                                            }
                                        },
                                        onClose: function () {
                                            // User closed popup without finishing payment
                                        }
                                    });
                                } else if (data.redirect_url) {
                                    window.open(data.redirect_url, '_blank');
                                }
                            } catch (err) {
                                btnPaySnap.disabled = false;
                                btnPaySnap.textContent = 'Bayar via Popup Midtrans';
                                if (qrErrorBox) {
                                    qrErrorBox.className = 'bg-rose-50 p-4 rounded-xl border border-rose-200 text-xs text-rose-800 font-medium';
                                    qrErrorBox.textContent = err.message || 'Terjadi kesalahan saat membuka popup Midtrans.';
                                    qrErrorBox.classList.remove('hidden');
                                }
                            }
                        });
                    }

                    if (btnDownloadQr) {
                        btnDownloadQr.addEventListener('click', function () {
                            if (!lastSvgMarkup) return;
                            const blob = new Blob([lastSvgMarkup], { type: 'image/svg+xml;charset=utf-8' });
                            const url = URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = url;
                            link.download = 'QRIS-Midtrans-' + orderResi + '.svg';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            URL.revokeObjectURL(url);
                        });
                    }

                    const btnDownloadStruk = document.getElementById('btn_download_struk');
                    if (btnDownloadStruk) {
                        btnDownloadStruk.addEventListener('click', function () {
                            const canvas = document.createElement('canvas');
                            canvas.width = 640;
                            canvas.height = 500;
                            const ctx = canvas.getContext('2d');
                            if (!ctx) return;

                            ctx.fillStyle = '#ffffff';
                            ctx.fillRect(0, 0, canvas.width, canvas.height);

                            ctx.strokeStyle = '#10b981';
                            ctx.lineWidth = 4;
                            ctx.strokeRect(16, 16, canvas.width - 32, canvas.height - 32);

                            ctx.fillStyle = '#065f46';
                            ctx.font = 'bold 22px sans-serif';
                            ctx.textAlign = 'center';
                            ctx.fillText('STRUK PEMBAYARAN SUDAHRUSAK', canvas.width / 2, 66);

                            ctx.fillStyle = '#047857';
                            ctx.font = '14px sans-serif';
                            ctx.fillText('Pembayaran Midtrans Berhasil Diterima (LUNAS)', canvas.width / 2, 92);

                            ctx.strokeStyle = '#a7f3d0';
                            ctx.lineWidth = 2;
                            ctx.beginPath();
                            ctx.moveTo(48, 114);
                            ctx.lineTo(canvas.width - 48, 114);
                            ctx.stroke();

                            const rows = [
                                ['No. Resi', '#' + orderResi],
                                ['ID Transaksi', document.getElementById('struk_order_id')?.textContent || '-'],
                                ['Customer', @json($order->nama_customers)],
                                ['Perangkat', @json($deviceLabel)],
                                ['Layanan', document.getElementById('struk_layanan')?.textContent || '-'],
                                ['Waktu Bayar', document.getElementById('struk_waktu')?.textContent || '-'],
                            ];

                            let y = 156;
                            rows.forEach(([label, val]) => {
                                ctx.textAlign = 'left';
                                ctx.fillStyle = '#475569';
                                ctx.font = '15px sans-serif';
                                ctx.fillText(label, 48, y);

                                ctx.textAlign = 'right';
                                ctx.fillStyle = '#0f172a';
                                ctx.font = 'bold 15px sans-serif';
                                ctx.fillText(String(val).slice(0, 42), canvas.width - 48, y);
                                y += 38;
                            });

                            ctx.strokeStyle = '#a7f3d0';
                            ctx.beginPath();
                            ctx.moveTo(48, y - 8);
                            ctx.lineTo(canvas.width - 48, y - 8);
                            ctx.stroke();

                            ctx.textAlign = 'left';
                            ctx.fillStyle = '#064e3b';
                            ctx.font = 'bold 18px sans-serif';
                            ctx.fillText('Total Dibayar', 48, y + 28);

                            ctx.textAlign = 'right';
                            ctx.fillStyle = '#047857';
                            ctx.font = 'bold 20px sans-serif';
                            ctx.fillText(document.getElementById('struk_total')?.textContent || '-', canvas.width - 48, y + 28);

                            const link = document.createElement('a');
                            link.download = 'Struk-SudahRusak-' + orderResi + '.png';
                            link.href = canvas.toDataURL('image/png');
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        });
                    }
                @endif
            });
        </script>
    </body>
</html>
