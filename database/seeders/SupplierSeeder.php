<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier; // 必须引入模型

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 建议使用这种方式，可以一次性插入多个
        $suppliers = [
            ['name' => 'Panasonic', 'contact_email' => 'panasonic@example.com'],
            ['name' => 'Dell', 'contact_email' => 'dell@example.com'],
            ['name' => 'Samsung', 'contact_email' => 'samsung@example.com'],
        ];

        foreach ($suppliers as $supplier) {
            // updateOrCreate 可以防止数据重复插入
            Supplier::updateOrCreate(
                ['name' => $supplier['name']], 
                $supplier
            );
        }
    }
}