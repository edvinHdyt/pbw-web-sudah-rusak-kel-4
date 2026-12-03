<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $devices = [
            // ASUS
            ['id_category' => 'Laptop', 'id_merk' => 'MRK001', 'model' => 'VivoBook'],
            ['id_category' => 'Laptop', 'id_merk' => 'MRK001', 'model' => 'ZenBook'],
            ['id_category' => 'Laptop', 'id_merk' => 'MRK001', 'model' => 'ROG'],

            // Acer
            ['id_category' => 'Laptop', 'id_merk' => 'MRK002', 'model' => 'Aspire'],
            ['id_category' => 'Laptop', 'id_merk' => 'MRK002', 'model' => 'Nitro'],

            // Lenovo
            ['id_category' => 'Laptop', 'id_merk' => 'MRK003', 'model' => 'ThinkPad'],
            ['id_category' => 'Laptop', 'id_merk' => 'MRK003', 'model' => 'IdeaPad'],

            // HP
            ['id_category' => 'Handphone', 'id_merk' => 'MRK004', 'model' => 'A17'],

            // Dell
            ['id_category' => 'Laptop', 'id_merk' => 'MRK005', 'model' => 'Inspiron'],

            // MSI
            ['id_category' => 'Laptop', 'id_merk' => 'MRK006', 'model' => 'Modern'],

            // Apple
            ['id_category' => 'Laptop', 'id_merk' => 'MRK007', 'model' => 'MacBook Air'],
        ];

        foreach ($devices as $device) {
            $category = DB::table('categories')
                ->where('nama_category', $device['id_category'])
                ->first();

            if (!$category) {
                continue;
            }

            $exists = DB::table('devices')
                ->where('id_category', $category->id_category)
                ->where('id_merk', $device['id_merk'])
                ->where('model', $device['model'])
                ->exists();

            if (!$exists) {
                DB::table('devices')->insert([
                    'id_device' => (string) Str::uuid(),
                    'id_category' => $category->id_category,
                    'id_merk' => $device['id_merk'],
                    'model' => $device['model'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}