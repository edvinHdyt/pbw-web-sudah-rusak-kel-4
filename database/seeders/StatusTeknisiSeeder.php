<?php

namespace Database\Seeders;

use App\Enums\EnumsStatusTeknisi;
use App\Models\StatusTeknisi;
use Illuminate\Database\Seeder;

class StatusTeknisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = [
            ['status' => EnumsStatusTeknisi::TERSEDIA],
            ['status' => EnumsStatusTeknisi::TIDAK_TERSEDIA]
        ];

        foreach ($status as $key => $value) {
            StatusTeknisi::create($value);
        }
    }
}
