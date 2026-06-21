<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $products = [
            [
                'name' => 'Ryzen 5 System Unit',
                'description' => 'Balanced system unit for gaming and everyday use.',
                'price' => 18999,
                'stock' => 8,
                'category' => 'Processor',
                'image' => 'AMD_Ryzen_3_3200g_Socket_Am4_3.6ghz_with_Radeon_Vega_8_Processor_MPK-a_2048x.webp',
            ],
            [
                'name' => 'ATX Motherboard',
                'description' => 'Stable board with modern expansion support.',
                'price' => 6499,
                'stock' => 10,
                'category' => 'Motherboard',
                'image' => '[B550M-K] Asus Prime B550M-K (Ryzen AM4) Micro ATX Motherboard.png',
            ],
            [
                'name' => '16GB DDR4 RAM',
                'description' => 'Fast dual-channel memory kit for daily performance.',
                'price' => 2599,
                'stock' => 14,
                'category' => 'RAM',
                'image' => 'T-Force Delta RGB 16GB (2 x 8GB).jpg',
            ],
            [
                'name' => 'GeForce Gaming GPU',
                'description' => 'Entry-level discrete graphics card for smooth visuals.',
                'price' => 12999,
                'stock' => 5,
                'category' => 'GPU',
                'image' => 'gpu gigabyte.webp',
            ],
            [
                'name' => 'Mid Tower PC Case',
                'description' => 'Airflow-focused chassis with tempered glass side panel.',
                'price' => 3499,
                'stock' => 12,
                'category' => 'Case',
                'image' => '[df-pollux-white] Darkflash Pollux - ATX Mid Tower White PC Case with 2x 140CM Rainbow Fan.png',
            ],
            [
                'name' => '650W PSU',
                'description' => 'Reliable power supply for mainstream builds.',
                'price' => 2799,
                'stock' => 9,
                'category' => 'Power Supply',
                'image' => '[FSP450-50SAC] FSP PSU 450W Power Supply Unit SFX Pro 450W 80+ Bronze Certification Active PFC (FSP450-50SAC).png',
            ],
            [
                'name' => '1TB SSD',
                'description' => 'High-speed storage for games and applications.',
                'price' => 3899,
                'stock' => 16,
                'category' => 'Storage',
                'image' => '[WDS100T3B0A] Western Digital WD Blue 1TB 2.5_ SATA III Internal SSD for Laptop & Desktop WDS100T3B0A itw.png',
            ],
            [
                'name' => 'Gaming Mouse',
                'description' => 'Responsive mouse with ergonomic grip.',
                'price' => 899,
                'stock' => 25,
                'category' => 'Mouse',
                'image' => null,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'Compact mechanical keyboard with tactile switches.',
                'price' => 1699,
                'stock' => 18,
                'category' => 'Keyboard',
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}