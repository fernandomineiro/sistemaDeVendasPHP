<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Smartphone Galaxy A52',
            'description' => 'Celular com tela AMOLED, 128GB, câmera de 64MP.',
            'price' => 1899.99,
        ]);

        Product::create([
            'name' => 'Notebook Dell Inspiron',
            'description' => 'Notebook com processador Core i5, 8GB RAM e SSD de 256GB.',
            'price' => 3200.00,
        ]);

        Product::create([
            'name' => 'Mouse Gamer Logitech G502',
            'description' => 'Mouse com 11 botões programáveis e sensor HERO 25K.',
            'price' => 250.50,
        ]);
    }
}