<?php

namespace App\Http\Controllers;

use App\Enums\EnumStatusConfirm;
use App\Enums\EnumStatusOrder;
use App\Enums\EnumsStatusTeknisi;
use App\Enums\EnumStatusPayment;
use App\Models\Order;
use App\Models\Price;
use App\Models\ShippingType;
use App\Models\StatusConfirmation;
use App\Models\StatusOrder;
use App\Models\StatusPayment;
use App\Models\StatusTeknisi;
use App\Models\Teknisi;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Display the customer landing, service tracking (connected to orders & prices), and QR payment page.
     */
    public function index(Request $request)
    {
        // Backfill missing no_resi on seeded orders created while model events were disabled
        Order::whereNull('no_resi')->orWhere('no_resi', '')->get()->each(function (Order $item) {
            $resiCode = strtoupper(substr((string) $item->id_order, 0, 8));
            while (Order::where('no_resi', $resiCode)->where('id_order', '!=', $item->id_order)->exists()) {
                $resiCode = strtoupper(substr((string) $item->id_order, 0, 6)) . random_int(10, 99);
            }
            $item->update(['no_resi' => $resiCode]);
        });

        $masterPrices = Price::orderBy('nominal_harga', 'asc')->get();
        $biayaKonsul = $this->resolveBiayaKonsul($masterPrices);
        $sampleOrders = Order::with(['status', 'device.merk'])
            ->whereNotNull('no_resi')
            ->latest('tanggal_order')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $resi = $request->query('resi', $request->query('search'));
        $order = null;
        $error = null;

        $tahap = 1;
        $isCancelled = false;
        $isCompleted = false;
        $deviceLabel = '-';
        $matchedPrice = null;
        $estimasiBiaya = 0;
        $repairBiayaNormal = 0;
        $paymentStatus = EnumStatusPayment::BELUM_DIBAYAR->value;

        if (filled($resi)) {
            $cleanResi = strtoupper(trim(ltrim((string) $resi, '#')));

            $order = Order::with([
                'device.merk',
                'device.category',
                'status',
                'statusConfirmation',
                'ShippingType',
                'teknisi',
                'statusPayment'
            ])
                ->whereRaw('UPPER(no_resi) = ?', [$cleanResi])
                ->first();

            if (! $order) {
                $error = 'Nomor resi #' . $cleanResi . ' tidak ditemukan. Pastikan nomor resi sesuai dengan data pesanan Anda.';
            } else {
                $tahap = $this->resolveTahap($order);
                $statusName = strtolower(trim($order->status?->nama_status ?? ''));
                $confEnum = $order->statusConfirmation?->status;

                $isCompleted = $statusName === strtolower(EnumStatusOrder::SELESAI->value);
                $isCancelled = $statusName === strtolower(EnumStatusOrder::DIBATALKAN->value)
                    || $confEnum === EnumStatusConfirm::DIBATALKAN;

                $category = $order->device?->category?->nama_category;
                $merk = $order->device?->merk?->merk;
                $model = $order->device?->model;
                $deviceName = trim(($merk ? $merk . ' ' : '') . ($model ?? ''));
                $deviceLabel = trim(($category ? $category . ' - ' : '') . $deviceName) ?: '-';

                $matchedPrice = $this->matchMasterPrice($order, $masterPrices, $isCancelled);
                $normalMatchedPrice = $isCancelled
                    ? $this->matchMasterPrice($order, $masterPrices, false)
                    : $matchedPrice;

                if ($isCancelled) {
                    $estimasiBiaya = $biayaKonsul;
                } elseif (! is_null($order->harga_akhir) && (int) $order->harga_akhir > 0) {
                    $estimasiBiaya = (int) $order->harga_akhir;
                } elseif ($matchedPrice) {
                    $estimasiBiaya = (int) $matchedPrice->nominal_harga;
                }

                $repairBiayaNormal = (! $isCancelled && ! is_null($order->harga_akhir) && (int) $order->harga_akhir > 0)
                    ? (int) $order->harga_akhir
                    : (int) ($normalMatchedPrice?->nominal_harga ?? 0);


                $rawStatusPayment = $order->statusPayment?->status;
                $paymentStatus = $rawStatusPayment instanceof \BackedEnum
                    ? $rawStatusPayment->value
                    : (string) ($rawStatusPayment ?? '-');
            }
        }

        return view('customer.index', compact(
            'order',
            'resi',
            'error',
            'masterPrices',
            'biayaKonsul',
            'sampleOrders',
            'tahap',
            'isCancelled',
            'isCompleted',
            'deviceLabel',
            'matchedPrice',
            'estimasiBiaya',
            'repairBiayaNormal',
            'paymentStatus'
        ));
    }

    /**
     * Update customer repair confirmation & shipping option directly on the orders table.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::with(['status', 'statusConfirmation'])->findOrFail($id);

        $validated = $request->validate([
            'status_perbaikan' => ['required', 'string', 'in:Menunggu Konfirmasi,Setuju Perbaikan,Dilanjutkan,Batalkan Perbaikan,Dibatalkan'],
            'pengantaran' => ['required', 'string', 'in:Diantar,Ambil Sendiri,Diambil'],
        ]);

        $isCompleted = strtolower(trim($order->status?->nama_status ?? '')) === strtolower(EnumStatusOrder::SELESAI->value);
        $isCancelChoice = in_array($validated['status_perbaikan'], ['Batalkan Perbaikan', 'Dibatalkan'], true);

        if ($isCompleted && $isCancelChoice) {
            return redirect()
                ->route('customer.index', ['resi' => $order->no_resi])
                ->with('error', 'Pesanan yang sudah selesai tidak dapat dibatalkan.');
        }

        // Map shipping selection into shipping_type master table (Diantar / Diambil)
        $dbShippingName = $validated['pengantaran'] === 'Diantar' ? 'Diantar' : 'Diambil';
        $shippingType = ShippingType::firstOrCreate(['nama_tipe_pengiriman' => $dbShippingName]);
        $order->id_tipe_pengiriman = $shippingType->id_tipe_pengiriman;

        $masterPrices = Price::orderBy('nominal_harga', 'asc')->get();
        $biayaKonsul = $this->resolveBiayaKonsul($masterPrices);

        if ($isCompleted) {
            $order->save();

            return redirect()
                ->route('customer.index', ['resi' => $order->no_resi])
                ->with('success', 'Metode pengantaran berhasil diperbarui.');
        }

        if ($isCancelChoice) {
            $confDibatalkan = StatusConfirmation::firstOrCreate(['status' => EnumStatusConfirm::DIBATALKAN]);
            $statusDibatalkan = StatusOrder::firstOrCreate(['nama_status' => EnumStatusOrder::DIBATALKAN->value]);

            $order->id_conf_status = $confDibatalkan->id_conf_status;
            $order->id_status = $statusDibatalkan->id_status_order;
            $order->harga_akhir = $biayaKonsul;

            $this->syncTeknisiAvailability($order->id_teknisi, EnumsStatusTeknisi::TERSEDIA);
        } elseif (in_array($validated['status_perbaikan'], ['Setuju Perbaikan', 'Dilanjutkan'], true)) {
            $confDilanjutkan = StatusConfirmation::firstOrCreate(['status' => EnumStatusConfirm::DILANJUTKAN]);
            $order->id_conf_status = $confDilanjutkan->id_conf_status;

            $currentStatus = strtolower(trim($order->status?->nama_status ?? ''));
            $advanceableStatuses = [
                '',
                strtolower(EnumStatusOrder::MENUNGGU_KONFIRMASI->value),
                strtolower(EnumStatusOrder::PENGECEKAN->value),
                strtolower(EnumStatusOrder::DIBATALKAN->value),
            ];

            if (in_array($currentStatus, $advanceableStatuses, true)) {
                if (filled($order->masalah_ditemukan) || ! is_null($order->harga_akhir)) {
                    $statusProses = StatusOrder::firstOrCreate(['nama_status' => EnumStatusOrder::PROSES_SERVICE->value]);
                    $order->id_status = $statusProses->id_status_order;
                    $this->syncTeknisiAvailability($order->id_teknisi, EnumsStatusTeknisi::TIDAK_TERSEDIA);
                } else {
                    $statusCek = StatusOrder::firstOrCreate(['nama_status' => EnumStatusOrder::PENGECEKAN->value]);
                    $order->id_status = $statusCek->id_status_order;
                }
            }

            if (is_null($order->harga_akhir) || (int) $order->harga_akhir === (int) $biayaKonsul) {
                $matched = $this->matchMasterPrice($order, $masterPrices, false);
                if ($matched) {
                    $order->harga_akhir = (int) $matched->nominal_harga;
                }
            }
        } else {
            $confMenunggu = StatusConfirmation::firstOrCreate(['status' => EnumStatusConfirm::MENUNGGU_KONFIRMASI]);
            $order->id_conf_status = $confMenunggu->id_conf_status;
        }

        $order->save();

        return redirect()
            ->route('customer.index', ['resi' => $order->no_resi])
            ->with('success', 'Konfirmasi perbaikan dan metode pengantaran berhasil disimpan.');
    }

    /**
     * Generate a Midtrans Core API QRIS payment transaction (with Sandbox simulation fallback).
     */
    public function createMidtransQris(Request $request, string $id)
    {
        $order = Order::with(['device.merk', 'device.category', 'status', 'statusConfirmation'])->findOrFail($id);
        $masterPrices = Price::orderBy('nominal_harga', 'asc')->get();
        $biayaKonsul = $this->resolveBiayaKonsul($masterPrices);

        $statusName = strtolower(trim($order->status?->nama_status ?? ''));
        $confEnum = $order->statusConfirmation?->status;
        $isCancelled = $statusName === strtolower(EnumStatusOrder::DIBATALKAN->value)
            || $confEnum === EnumStatusConfirm::DIBATALKAN;

        $matchedPrice = $this->matchMasterPrice($order, $masterPrices, $isCancelled);

        if ($isCancelled) {
            $grossAmount = $biayaKonsul;
            $layananLabel = $matchedPrice?->deskripsi ?? 'Biaya Konsultasi & Pengecekan';
        } elseif (! is_null($order->harga_akhir) && (int) $order->harga_akhir > 0) {
            $grossAmount = (int) $order->harga_akhir;
            $layananLabel = $matchedPrice?->deskripsi ?? ($order->masalah_ditemukan ?: $order->keluhan);
        } elseif ($request->filled('nominal_harga') && (int) $request->input('nominal_harga') > 0) {
            $selectedMaster = $masterPrices->first(fn (Price $p) => (int) $p->nominal_harga === (int) $request->input('nominal_harga'));
            $grossAmount = $selectedMaster
                ? (int) $selectedMaster->nominal_harga
                : ($matchedPrice ? (int) $matchedPrice->nominal_harga : $biayaKonsul);
            $layananLabel = $selectedMaster?->deskripsi ?? ($matchedPrice?->deskripsi ?? $order->keluhan);
        } else {
            $grossAmount = $matchedPrice ? (int) $matchedPrice->nominal_harga : $biayaKonsul;
            $layananLabel = $matchedPrice?->deskripsi ?? $order->keluhan;
        }

        $grossAmount = max(1000, (int) $grossAmount);
        $expirySeconds = max(15, (int) config('services.midtrans.qris_expiry_seconds', 120));
        $expiresAt = now()->addSeconds($expirySeconds);

        $resiPart = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($order->no_resi ?: substr((string) $order->id_order, 0, 8))));
        $midtransOrderId = 'SR-' . $resiPart . '-' . now()->format('His') . random_int(10, 99);
        $order->id_bayar_midtrans = $midtransOrderId;
        $order->save();
        $serverKey = trim((string) config('services.midtrans.server_key'));

        if ($serverKey !== '') {
            $isProduction = (bool) config('services.midtrans.is_production', false);
            $baseUrl = $isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
            $expiryMinutes = max(1, (int) ceil($expirySeconds / 60));

            try {
                $response = Http::withBasicAuth($serverKey, '')
                    ->acceptJson()
                    ->timeout(15)
                    ->post("{$baseUrl}/v2/charge", [
                        'payment_type' => 'qris',
                        'transaction_details' => [
                            'order_id' => $midtransOrderId,
                            'gross_amount' => $grossAmount,
                        ],
                        'item_details' => [[
                            'id' => substr((string) ($matchedPrice?->id_price ?? 'SRV-01'), 0, 36),
                            'price' => $grossAmount,
                            'quantity' => 1,
                            'name' => substr((string) $layananLabel, 0, 50),
                        ]],
                        'customer_details' => [
                            'first_name' => substr((string) $order->nama_customers, 0, 50),
                            'phone' => (string) $order->nomor_telpon,
                        ],
                        'qris' => [
                            'acquirer' => 'gopay',
                        ],
                        'custom_expiry' => [
                            'order_time' => now()->format('Y-m-d H:i:s O'),
                            'expiry_duration' => $expiryMinutes,
                            'unit' => 'minute',
                        ],
                    ]);

                $data = $response->json() ?? [];

                if ($response->successful() && in_array((string) ($data['status_code'] ?? ''), ['200', '201'], true)) {
                    $qrAction = collect($data['actions'] ?? [])->firstWhere('name', 'generate-qr-code');

                    return response()->json([
                        'success' => true,
                        'mode' => 'midtrans_live',
                        'provider' => $isProduction ? 'Midtrans QRIS' : 'Midtrans Sandbox QRIS',
                        'midtrans_order_id' => $data['order_id'] ?? $midtransOrderId,
                        'transaction_id' => $data['transaction_id'] ?? null,
                        'gross_amount' => $grossAmount,
                        'formatted_amount' => 'Rp ' . number_format($grossAmount, 0, ',', '.'),
                        'layanan' => $layananLabel,
                        'qr_string' => $data['qr_string'] ?? null,
                        'qr_image_url' => $qrAction['url'] ?? null,
                        'expires_in_seconds' => $expirySeconds,
                        'expires_at_iso' => $expiresAt->toIso8601String(),
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => $data['status_message'] ?? 'Gagal menghubungi layanan Midtrans QRIS.',
                ], 422);
            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Koneksi ke Midtrans gagal: ' . $e->getMessage(),
                ], 502);
            }
        }

        // Sandbox simulation fallback when MIDTRANS_SERVER_KEY is not configured yet
        $simulatedQrString = implode("\n", [
            'MIDTRANS QRIS (SANDBOX)',
            'Order ID: ' . $midtransOrderId,
            'No. Resi: #' . $order->no_resi,
            'Customer: ' . $order->nama_customers,
            'Layanan: ' . $layananLabel,
            'Total Bayar: Rp ' . number_format($grossAmount, 0, ',', '.'),
            'Berlaku s/d: ' . $expiresAt->format('H:i:s'),
        ]);

        return response()->json([
            'success' => true,
            'mode' => 'midtrans_simulation',
            'provider' => 'Midtrans QRIS (Mode Simulasi Sandbox)',
            'midtrans_order_id' => $midtransOrderId,
            'transaction_id' => (string) Str::uuid(),
            'gross_amount' => $grossAmount,
            'formatted_amount' => 'Rp ' . number_format($grossAmount, 0, ',', '.'),
            'layanan' => $layananLabel,
            'qr_string' => $simulatedQrString,
            'qr_image_url' => null,
            'expires_in_seconds' => $expirySeconds,
            'expires_at_iso' => $expiresAt->toIso8601String(),
        ]);
    }

    /**
     * Generate a Midtrans Snap token for the official Midtrans payment popup.
     */
    public function createMidtransSnap(Request $request, string $id)
    {
        $order = Order::with(['device.merk', 'device.category', 'status', 'statusConfirmation'])->findOrFail($id);
        $masterPrices = Price::orderBy('nominal_harga', 'asc')->get();
        $biayaKonsul = $this->resolveBiayaKonsul($masterPrices);

        $statusName = strtolower(trim($order->status?->nama_status ?? ''));
        $confEnum = $order->statusConfirmation?->status;
        $isCancelled = $statusName === strtolower(EnumStatusOrder::DIBATALKAN->value)
            || $confEnum === EnumStatusConfirm::DIBATALKAN;

        $matchedPrice = $this->matchMasterPrice($order, $masterPrices, $isCancelled);

        if ($isCancelled) {
            $grossAmount = $biayaKonsul;
            $layananLabel = $matchedPrice?->deskripsi ?? 'Biaya Konsultasi & Pengecekan';
        } elseif (! is_null($order->harga_akhir) && (int) $order->harga_akhir > 0) {
            $grossAmount = (int) $order->harga_akhir;
            $layananLabel = $matchedPrice?->deskripsi ?? ($order->masalah_ditemukan ?: $order->keluhan);
        } elseif ($request->filled('nominal_harga') && (int) $request->input('nominal_harga') > 0) {
            $selectedMaster = $masterPrices->first(fn (Price $p) => (int) $p->nominal_harga === (int) $request->input('nominal_harga'));
            $grossAmount = $selectedMaster
                ? (int) $selectedMaster->nominal_harga
                : ($matchedPrice ? (int) $matchedPrice->nominal_harga : $biayaKonsul);
            $layananLabel = $selectedMaster?->deskripsi ?? ($matchedPrice?->deskripsi ?? $order->keluhan);
        } else {
            $grossAmount = $matchedPrice ? (int) $matchedPrice->nominal_harga : $biayaKonsul;
            $layananLabel = $matchedPrice?->deskripsi ?? $order->keluhan;
        }

        $grossAmount = max(1000, (int) $grossAmount);
        $expirySeconds = max(15, (int) config('services.midtrans.qris_expiry_seconds', 120));
        $resiPart = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($order->no_resi ?: substr((string) $order->id_order, 0, 8))));
        $midtransOrderId = 'SR-' . $resiPart . '-' . now()->format('His') . random_int(10, 99);

        $order->id_bayar_midtrans = $midtransOrderId;
        $order->save();

        $serverKey = trim((string) config('services.midtrans.server_key'));
        if ($serverKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum diisi di .env.',
            ], 422);
        }

        $isProduction = (bool) config('services.midtrans.is_production', false);
        $snapBaseUrl = $isProduction ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
        $expiryMinutes = max(1, (int) ceil($expirySeconds / 60));

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->post("{$snapBaseUrl}/snap/v1/transactions", [
                    'transaction_details' => [
                        'order_id' => $midtransOrderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'item_details' => [[
                        'id' => substr((string) ($matchedPrice?->id_price ?? 'SRV-01'), 0, 36),
                        'price' => $grossAmount,
                        'quantity' => 1,
                        'name' => substr((string) $layananLabel, 0, 50),
                    ]],
                    'customer_details' => [
                        'first_name' => substr((string) $order->nama_customers, 0, 50),
                        'phone' => (string) $order->nomor_telpon,
                    ],
                    'expiry' => [
                        'unit' => 'minutes',
                        'duration' => $expiryMinutes,
                    ],
                ]);

            $data = $response->json() ?? [];

            if ($response->successful() && ! empty($data['token'])) {
                return response()->json([
                    'success' => true,
                    'snap_token' => $data['token'],
                    'redirect_url' => $data['redirect_url'] ?? null,
                    'midtrans_order_id' => $midtransOrderId,
                    'gross_amount' => $grossAmount,
                    'formatted_amount' => 'Rp ' . number_format($grossAmount, 0, ',', '.'),
                    'layanan' => $layananLabel,
                    'expires_in_seconds' => $expirySeconds,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $data['error_messages'][0] ?? ($data['status_message'] ?? 'Gagal membuat transaksi Midtrans Snap.'),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Koneksi ke Midtrans Snap gagal: ' . $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Check Midtrans Core API transaction status for an active QRIS payment.
     */
    public function checkMidtransStatus(string $id, string $midtransOrderId)
    {
        $order = Order::findOrFail($id);
        $resiPart = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($order->no_resi ?: substr((string) $order->id_order, 0, 8))));

        if (! str_starts_with($midtransOrderId, 'SR-' . $resiPart . '-')) {
            abort(403);
        }

        $serverKey = trim((string) config('services.midtrans.server_key'));

        if ($serverKey === '') {
            return response()->json([
                'success' => true,
                'mode' => 'midtrans_simulation',
                'transaction_status' => 'pending',
            ]);
        }

        $isProduction = (bool) config('services.midtrans.is_production', false);
        $baseUrl = $isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';

        try {
            $res = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->get("{$baseUrl}/v2/{$midtransOrderId}/status");

            $data = $res->json() ?? [];

            $transactionStatus = $data["transaction_status"] ?? null;
            $fraudStatus = $payload['fraud_status'] ?? null;
            $isPaid = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if($isPaid){
                $statusBayar = StatusPayment::where('status', EnumStatusPayment::LUNAS)->get()->first();

                if($statusBayar){
                    $order->id_status_bayar = $statusBayar->id_status_bayar;
                    $order->save();
                }
            }

            return response()->json([
                'success' => true,
                'mode' => 'midtrans_live',
                'transaction_status' => $data['transaction_status'] ?? 'pending',
                'status_code' => $data['status_code'] ?? null,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'transaction_status' => 'pending',
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Resolve consultation fee from Harga Master (prices table).
     */
    protected function resolveBiayaKonsul(Collection $masterPrices): int
    {
        $konsul = $masterPrices->first(function (Price $price) {
            return preg_match('/konsul|pengecekan|batal/i', $price->deskripsi ?? '') === 1;
        });

        if ($konsul) {
            return (int) $konsul->nominal_harga;
        }

        $first = $masterPrices->first();

        return $first ? (int) $first->nominal_harga : 50000;
    }

    /**
     * Match an order's findings/complaint/price against Harga Master entries.
     */
    protected function matchMasterPrice(Order $order, Collection $masterPrices, bool $isCancelled): ?Price
    {
        if ($masterPrices->isEmpty()) {
            return null;
        }

        if ($isCancelled) {
            return $masterPrices->first(function (Price $price) {
                return preg_match('/konsul|pengecekan|batal/i', $price->deskripsi ?? '') === 1;
            }) ?? $masterPrices->first();
        }

        if (! is_null($order->harga_akhir) && (int) $order->harga_akhir > 0) {
            $exact = $masterPrices->first(fn (Price $p) => (int) $p->nominal_harga === (int) $order->harga_akhir);
            if ($exact) {
                return $exact;
            }
        }

        $haystack = strtolower(trim(($order->masalah_ditemukan ?? '') . ' ' . ($order->keluhan ?? '')));
        if ($haystack === '') {
            return null;
        }

        $keywordRules = [
            ['order' => ['lcd', 'layar', 'touchscreen'], 'price' => ['lcd', 'layar', 'touchscreen']],
            ['order' => ['ic power', 'motherboard', 'mati total'], 'price' => ['ic', 'motherboard']],
            ['order' => ['keyboard', 'speaker', 'tombol'], 'price' => ['keyboard', 'speaker']],
            ['order' => ['baterai'], 'price' => ['baterai']],
            ['order' => ['charger', 'konektor', 'charging', 'port'], 'price' => ['charger', 'konektor', 'port']],
            ['order' => ['software', 'install', 'restart', 'corrupt'], 'price' => ['software', 'instalasi']],
        ];

        foreach ($keywordRules as $rule) {
            if ($this->containsAny($haystack, $rule['order'])) {
                $matched = $masterPrices->first(function (Price $price) use ($rule) {
                    return $this->containsAny(strtolower($price->deskripsi ?? ''), $rule['price']);
                });

                if ($matched) {
                    return $matched;
                }
            }
        }

        return null;
    }

    /**
     * Map status_orders & status_confirmations into stepper steps 1..4.
     */
    protected function resolveTahap(Order $order): int
    {
        $statusName = strtolower(trim($order->status?->nama_status ?? ''));
        $confEnum = $order->statusConfirmation?->status;

        if ($statusName === strtolower(EnumStatusOrder::SELESAI->value)) {
            return 4;
        }

        if ($statusName === strtolower(EnumStatusOrder::PROSES_SERVICE->value)) {
            return 3;
        }

        if (
            $statusName === strtolower(EnumStatusOrder::PENGECEKAN->value)
            || $statusName === strtolower(EnumStatusOrder::DIBATALKAN->value)
            || $confEnum === EnumStatusConfirm::DIBATALKAN
        ) {
            return 2;
        }

        if ($statusName === strtolower(EnumStatusOrder::MENUNGGU_KONFIRMASI->value)) {
            return (filled($order->masalah_ditemukan) || ! is_null($order->harga_akhir)) ? 2 : 1;
        }

        return 1;
    }

    /**
     * Null-safe sync of technician availability in teknisi table.
     */
    protected function syncTeknisiAvailability(?string $idTeknisi, EnumsStatusTeknisi $targetStatus): void
    {
        if (blank($idTeknisi)) {
            return;
        }

        $statusTeknisiId = StatusTeknisi::where('status', $targetStatus)->value('id_status_teknisi');
        $teknisi = Teknisi::where('id_user', $idTeknisi)->first();

        if ($teknisi && $statusTeknisiId) {
            $teknisi->id_status_teknisi = $statusTeknisiId;
            $teknisi->save();
        }
    }

    private function containsAny(string $text, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($text, $needle)) {
                return true;
            }
        }

        return false;
    }
}
