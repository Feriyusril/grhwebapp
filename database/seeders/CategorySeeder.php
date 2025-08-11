<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kaos Polos',
                'slug' => 'kaos-polos',
                'description' => 'Kaos polos berkualitas tinggi untuk custom DTF printing',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Kaos Premium',
                'slug' => 'kaos-premium',
                'description' => 'Kaos premium dengan bahan terbaik',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Kaos Anak',
                'slug' => 'kaos-anak',
                'description' => 'Kaos khusus untuk anak-anak',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
