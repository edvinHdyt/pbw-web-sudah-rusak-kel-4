<?php

namespace Database\Seeders;

use App\Enums\EnumStatusPayment;
use App\Models\StatusPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $status = [
            ['status' => EnumStatusPayment::BELUM_DIBAYAR],
            ['status' => EnumStatusPayment::LUNAS],
        ];

        foreach ($status as $key => $value) {
            StatusPayment::create($value);
        }
    }
}
