<?php

namespace Database\Seeders;

use App\Models\User; // 确保引用了 User 模型
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. 优先创建测试用户，方便之后测试 Sanctum 登录
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // 默认密码设置为 password
        ]);

        // 2. 调用其他表的 Seeder
        $this->call([
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class, // 必须放在最后，因为它依赖前两张表
        ]);
    }
}
