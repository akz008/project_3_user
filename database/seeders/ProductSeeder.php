<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run() {
    $products = [
        ['name' => 'Bata Merah',   'price' => 1500,  'category' => 'Bahan Bangunan', 'unit' => 'lusin', 'stock' => 500],
        ['name' => 'Bata Hebel',   'price' => 7000,  'category' => 'Bahan Bangunan', 'unit' => 'pcs',   'stock' => 300],
        ['name' => 'Pasir 10 Kg',  'price' => 10000, 'category' => 'Bahan Bangunan', 'unit' => 'sak',   'stock' => 200],
        ['name' => 'Semen 1 Kg',   'price' => 4000,  'category' => 'Bahan Bangunan', 'unit' => 'kg',    'stock' => 1000],
        ['name' => 'Mangkok Plastik','price'=> 5000, 'category' => 'Alat Rumah Tangga','unit'=> 'pcs',  'stock' => 150],
        // ... tambahkan produk lainnya
    ];

    foreach ($products as $product) {
        \App\Models\Product::create($product);
         }
    }
}