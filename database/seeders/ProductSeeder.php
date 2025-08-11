<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\ProductImage;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kaosPolosCategory = Category::where('slug', 'kaos-polos')->first();
        $kaosPremiumCategory = Category::where('slug', 'kaos-premium')->first();

        // Kaos Polos DTF Ready
        $product1 = Product::create([
            'category_id' => $kaosPolosCategory->id,
            'name' => 'Kaos Polos Cotton Combed 30s',
            'slug' => 'kaos-polos-cotton-combed-30s',
            'description' => 'Kaos polos berbahan cotton combed 30s yang nyaman dan berkualitas tinggi. Cocok untuk custom printing DTF dengan hasil yang tajam dan tahan lama.',
            'short_description' => 'Kaos polos cotton combed 30s berkualitas tinggi',
            'base_price' => 45000,
            'tags' => ['DTF Ready', 'Cotton Combed', 'Nyaman'],
            'is_customizable' => true,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        // Variants untuk product 1
        $colors = ['Putih', 'Hitam', 'Navy', 'Merah', 'Abu-abu'];
        $sizes = ['S', 'M', 'L', 'XL', '2XL', '3XL'];

        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $basePrice = $product1->base_price;
                if (in_array($size, ['XL', '2XL', '3XL'])) {
                    $basePrice += 5000; // surcharge untuk ukuran besar
                }

                Variant::create([
                    'product_id' => $product1->id,
                    'color' => $color,
                    'size' => $size,
                    'sku' => 'KP-CC30-' . strtoupper(substr($color, 0, 3)) . '-' . $size,
                    'base_price' => $basePrice,
                    'stock' => rand(10, 50),
                    'is_active' => true,
                ]);
            }
        }

        // Product Images
        ProductImage::create([
            'product_id' => $product1->id,
            'variant_id' => null,
            'image_path' => 'https://via.placeholder.com/600x600/FFFFFF/000000?text=Kaos+Polos+Putih',
            'type' => 'main',
            'alt_text' => 'Kaos Polos Cotton Combed 30s',
            'sort_order' => 1,
        ]);

        // Kaos Premium
        $product2 = Product::create([
            'category_id' => $kaosPremiumCategory->id,
            'name' => 'Kaos Premium Bamboo Fiber',
            'slug' => 'kaos-premium-bamboo-fiber',
            'description' => 'Kaos premium berbahan bamboo fiber yang super lembut, anti-bakteri, dan ramah lingkungan. Memberikan kenyamanan maksimal sepanjang hari.',
            'short_description' => 'Kaos premium bamboo fiber anti-bakteri',
            'base_price' => 75000,
            'tags' => ['Premium', 'Bamboo Fiber', 'Anti-bakteri', 'Eco-friendly'],
            'is_customizable' => true,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        // Variants untuk product 2
        foreach (['Putih', 'Hitam', 'Navy'] as $color) {
            foreach ($sizes as $size) {
                $basePrice = $product2->base_price;
                if (in_array($size, ['XL', '2XL', '3XL'])) {
                    $basePrice += 8000; // surcharge lebih tinggi untuk premium
                }

                Variant::create([
                    'product_id' => $product2->id,
                    'color' => $color,
                    'size' => $size,
                    'sku' => 'KP-BF-' . strtoupper(substr($color, 0, 3)) . '-' . $size,
                    'base_price' => $basePrice,
                    'stock' => rand(5, 25),
                    'is_active' => true,
                ]);
            }
        }

        ProductImage::create([
            'product_id' => $product2->id,
            'variant_id' => null,
            'image_path' => 'https://via.placeholder.com/600x600/000000/FFFFFF?text=Kaos+Premium+Bamboo',
            'type' => 'main',
            'alt_text' => 'Kaos Premium Bamboo Fiber',
            'sort_order' => 1,
        ]);

        // Tambah beberapa produk lagi untuk variasi
        for ($i = 3; $i <= 10; $i++) {
            $product = Product::create([
                'category_id' => $kaosPolosCategory->id,
                'name' => "Kaos Polos Model $i",
                'slug' => "kaos-polos-model-$i",
                'description' => "Kaos polos model $i dengan kualitas terjamin dan nyaman dipakai.",
                'short_description' => "Kaos polos model $i berkualitas",
                'base_price' => rand(35000, 65000),
                'tags' => ['DTF Ready', 'Comfortable'],
                'is_customizable' => true,
                'is_active' => true,
                'is_featured' => $i <= 5,
                'sort_order' => $i,
            ]);

            // Buat beberapa varian untuk setiap produk
            foreach (['Putih', 'Hitam'] as $color) {
                foreach (['S', 'M', 'L', 'XL'] as $size) {
                    $basePrice = $product->base_price;
                    if ($size === 'XL') {
                        $basePrice += 5000;
                    }

                    Variant::create([
                        'product_id' => $product->id,
                        'color' => $color,
                        'size' => $size,
                        'sku' => "KP-M$i-" . strtoupper(substr($color, 0, 3)) . '-' . $size,
                        'base_price' => $basePrice,
                        'stock' => rand(5, 30),
                        'is_active' => true,
                    ]);
                }
            }

            ProductImage::create([
                'product_id' => $product->id,
                'variant_id' => null,
                'image_path' => "https://via.placeholder.com/600x600/CCCCCC/333333?text=Kaos+Model+$i",
                'type' => 'main',
                'alt_text' => "Kaos Polos Model $i",
                'sort_order' => 1,
            ]);
        }
    }
}
