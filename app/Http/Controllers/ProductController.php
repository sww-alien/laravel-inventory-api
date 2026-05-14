<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Use Form Request classes for validation 
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

// Use API Resources for response formatting 
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    // 列表：支持分页 + 筛选
    public function index(Request $request)
    {
        $query = Product::with(['category', 'suppliers']);

        // 如果传了 ?include_deleted=1，则包含已删除的产品
        if ($request->query('include_deleted')) {
            $query->withTrashed();
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->stock_status === 'low') {
            $query->lowStock(5);
        }

        return ProductResource::collection($query->paginate(10));
    }

    // 详情：自动格式化响应
    public function show(Product $product)
    {
        return new ProductResource($product->load(['category', 'suppliers']));
    }

    // 创建：事务保障 + 自动验证
    public function store(StoreProductRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            if ($request->has('supplier_ids')) {
                $product->suppliers()->sync($request->supplier_ids);
            }

            return new ProductResource($product->load('suppliers'));
        });
    }

    // 更新：修复了之前的 create 残留问题
    public function update(UpdateProductRequest $request, Product $product)
    {
        return DB::transaction(function () use ($request, $product) {
            $product->update($request->validated());

            if ($request->has('supplier_ids')) {
                $product->suppliers()->sync($request->supplier_ids);
            }

            return new ProductResource($product->load(['category', 'suppliers']));
        });
    }

    // 删除
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => '产品已移至回收站（软删除成功）']);
    }
}
