<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Menu Makanan
            ['name' => 'Nasi Timbel Komplit', 'sku' => 'WS-001', 'price' => 35000, 'stock' => 50],
            ['name' => 'Ayam Bakar Madu', 'sku' => 'WS-002', 'price' => 25000, 'stock' => 40],
            ['name' => 'Gurame Gurih Pesmol', 'sku' => 'WS-003', 'price' => 65000, 'stock' => 15],
            ['name' => 'Sayur Asem', 'sku' => 'WS-004', 'price' => 12000, 'stock' => 100],
            // Menu Minuman
            ['name' => 'Es Kopi Susu Aren', 'sku' => 'KC-001', 'price' => 18000, 'stock' => 60],
            ['name' => 'Cold Brew Signature', 'sku' => 'KC-002', 'price' => 22000, 'stock' => 30],
            ['name' => 'Es Teh Manis', 'sku' => 'WS-005', 'price' => 5000, 'stock' => 200],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
