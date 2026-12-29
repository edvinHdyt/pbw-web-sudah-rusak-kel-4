<?php

namespace Database\Seeders;

use App\Models\Price;
use Illuminate\Database\Seeder;

class PriceConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $consultations = [
            [
                'nominal_harga' => 50000,
                'deskripsi' => 'Konsultasi pengecekan awal perangkat',
            ],
        ];

        foreach ($consultations as $item) {
            Price::firstOrCreate(
                ['deskripsi' => $item['deskripsi']],
                ['nominal_harga' => $item['nominal_harga']]
            );
        }
    }
}
