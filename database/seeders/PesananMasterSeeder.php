<?php

namespace Database\Seeders;

use App\Models\JenisService;
use App\Models\StatusOrder;
use App\Models\TipePengiriman;
use Illuminate\Database\Seeder;

class PesananMasterSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Menunggu', 'Pengecekan', 'Selesai'] as $nama) {
            StatusOrder::firstOrCreate(['nama_status' => $nama]);
        }

        foreach (['Pengecekan Barang', 'Perbaikan', 'Penggantian Komponen'] as $nama) {
            JenisService::firstOrCreate(['nama_service' => $nama]);
        }

        foreach (['Antar Sendiri', 'Dijemput', 'Kurir'] as $nama) {
            TipePengiriman::firstOrCreate(['nama_tipe_pengiriman' => $nama]);
        }
    }
}