<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase; // 每次测试后自动重置数据库

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        // 模拟已登录的用户
        $this->user = User::factory()->create();
    }

    /** @test */
    public function unauthenticated_user_cannot_access_products()
    {
        // 测试 1: 未认证拦截
        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_list_products()
    {
        // 测试 2: 获取产品列表
        Product::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
                         ->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }

    /** @test */
    public function can_create_product_with_suppliers()
    {
        // 测试 3: 创建产品并关联供应商
        $category = Category::factory()->create();
        $suppliers = Supplier::factory()->count(2)->create();

        $payload = [
            'category_id' => $category->id,
            'name' => 'Test Chair',
            'contact_email' => 'test@example.com',
            'price' => 299.00,
            'stock_quantity' => 10,
            'supplier_ids' => $suppliers->pluck('id')->toArray()
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/products', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Test Chair');
        
        $this->assertDatabaseHas('products', ['name' => 'Test Chair']);
        // 验证多对多关联是否成功同步
        $this->assertCount(2, Product::first()->suppliers);
    }

    /** @test */
    public function can_soft_delete_a_product()
    {
        // 测试 4: 软删除验证
        $product = Product::factory()->create();

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        
        // 核心验证：数据库里依然有这条记录，但 deleted_at 不为空
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    /** @test */
    public function cannot_create_product_with_invalid_data()
    {
        // 测试 5: 验证失败处理
        $response = $this->actingAs($this->user)
                         ->postJson('/api/products', [
                             'name' => '', // 名称不能为空
                             'price' => 'invalid-price'
                         ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'price']);
    }
}