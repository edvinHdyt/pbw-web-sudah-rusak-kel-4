<?php

namespace Database\Seeders;

use App\Enums\EnumStatusConfirm;
use App\Models\StatusConfirmation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusConfirmationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = [
            ['status' => EnumStatusConfirm::MENUNGGU_KONFIRMASI],
            ['status' => EnumStatusConfirm::DILANJUTKAN],
            ['status' => EnumStatusConfirm::DIBATALKAN],
        ];

        foreach ($status as $key => $value) {
            StatusConfirmation::create($value);
        }
    }
}
