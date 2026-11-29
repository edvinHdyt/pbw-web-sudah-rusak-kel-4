<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_category' => 'Laptop',
                'deskripsi' => 'Perangkat komputer portabel',
            ],
            [
                'nama_category' => 'Desktop',
                'deskripsi' => 'Perangkat komputer meja',
            ],
            [
                'nama_category' => 'Handphone',
                'deskripsi' => 'Telephone genggam pintar',
            ],
            [
                'nama_category' => 'Printer',
                'deskripsi' => 'Perangkat pencetak dokumen',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_category' => $category['nama_category']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
