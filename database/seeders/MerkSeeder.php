<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MerkSeeder extends Seeder
{
    public function run(): void
    {
        $merks = [
            [
                'id_merk' => 'MRK001',
                'merk' => 'ASUS',
            ],
            [
                'id_merk' => 'MRK002',
                'merk' => 'Acer',
            ],
            [
                'id_merk' => 'MRK003',
                'merk' => 'Lenovo',
            ],
            [
                'id_merk' => 'MRK004',
                'merk' => 'Samsung',
            ],
            [
                'id_merk' => 'MRK005',
                'merk' => 'Dell',
            ],
            [
                'id_merk' => 'MRK006',
                'merk' => 'MSI',
            ],
            [
                'id_merk' => 'MRK007',
                'merk' => 'Apple',
            ],
        ];

        foreach ($merks as $merk) {
            DB::table('merks')->updateOrInsert(
                ['id_merk' => $merk['id_merk']],
                [
                    'merk' => $merk['merk'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}