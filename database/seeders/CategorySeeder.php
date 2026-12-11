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
                'name' => 'Bouquet',
                'description' => 'Rangkaian bunga dalam bentuk buket.'
            ],
            [
                'name' => 'Flower Box',
                'description' => 'Rangkaian bunga dalam kotak.'
            ],
            [
                'name' => 'Wedding Flower',
                'description' => 'Rangkaian bunga untuk pernikahan.'
            ],
            [
                'name' => 'Single Flower',
                'description' => 'Bunga satuan untuk hadiah.'
            ],
            [
                'name' => 'Artificial Flower',
                'description' => 'Rangkaian bunga artificial.'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}