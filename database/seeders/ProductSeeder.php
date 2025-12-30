<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'sku' => 'PA-24-001',
                'name' => 'Panci Aluminium 24cm',
                'category' => 'Masak',
                'price' => 125000,
                'cost' => 85000,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1585442245468-b2e4a3d08954?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'GK-06-002',
                'name' => 'Gelas Kaca Set 6pcs',
                'category' => 'Minum',
                'price' => 45000,
                'cost' => 28000,
                'stock' => 5,
                'image' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'PK-04-003',
                'name' => 'Piring Keramik Set 4pcs',
                'category' => 'Makan',
                'price' => 85000,
                'cost' => 55000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1603199506016-b9a594b593c0?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'WT-28-004',
                'name' => 'Wajan Teflon 28cm',
                'category' => 'Masak',
                'price' => 175000,
                'cost' => 120000,
                'stock' => 4,
                'image' => 'https://images.unsplash.com/photo-1574269909862-7e1d70bb8078?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'TK-L-005',
                'name' => 'Talenan Kayu Besar',
                'category' => 'Masak',
                'price' => 35000,
                'cost' => 22000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1605433247501-698725862cea?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'KG-02-006',
                'name' => 'Kompor Gas 2 Tungku',
                'category' => 'Masak',
                'price' => 450000,
                'cost' => 320000,
                'stock' => 1,
                'image' => 'https://images.unsplash.com/photo-1585664811087-47f65abbad64?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'TA-2L-007',
                'name' => 'Termos Air 2L',
                'category' => 'Minum',
                'price' => 65000,
                'cost' => 42000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&h=400&fit=crop',
            ],
            [
                'sku' => 'PD-03-008',
                'name' => 'Pisau Dapur Set 3pcs',
                'category' => 'Masak',
                'price' => 95000,
                'cost' => 65000,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1593618998160-e34014e67546?w=400&h=400&fit=crop',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
