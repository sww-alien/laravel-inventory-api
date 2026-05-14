<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = \App\Models\Category::first();
        $suppliers = \App\Models\Supplier::all();

        $product = \App\Models\Product::updateOrCreate(
            ['name' => 'Panasonic OLED TV'],
            [
                'category_id' => $category->id,
                'price' => 5999,
                'stock_quantity' => 10
            ]
        );

        // 这一步会自动填入 product_supplier 表
        $product->suppliers()->sync($suppliers->pluck('id'));
    }
}
