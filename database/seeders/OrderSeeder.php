<?php

namespace Database\Seeders;
use App\Models\StatusOrder;
use App\Models\ShippingType;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Pengecekan', 'Proses Service', 'Selesai', 'Dibatalkan', 'Menunggu Konfirmasi'] as $nama) {
            StatusOrder::firstOrCreate(['nama_status' => $nama]);
        }

        foreach (['Diantar', 'Diambil'] as $nama) {
            ShippingType::firstOrCreate(['nama_tipe_pengiriman' => $nama]);
        }
    }
}
