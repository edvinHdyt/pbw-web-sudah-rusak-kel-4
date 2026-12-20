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
            ],
            [
                'nama_category' => 'PC',
            ],
            [
                'nama_category' => 'Handphone',
            ],
            [
                'nama_category' => 'Printer',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_category' => $category['nama_category']]
            );
        }
    }
}
