<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * 创建供应商的 API
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:suppliers,name|max:255',
        ]);

        $supplier = Supplier::create($validated);

        return response()->json($supplier, 201);
    }

    public function update(Request $request, $id)
    {
        // 1. 验证数据
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        // 2. 找到对应的供应商
        $supplier = \App\Models\Supplier::find($id);

        if (!$supplier) {
            return response()->json(['message' => '找不到该供应商'], 404);
        }

        // 3. 执行更新
        $supplier->update($validated);

        return response()->json($supplier);
    }

    public function destroy($id)
    {
        // 使用 withTrashed() 包含已经被软删除的数据
        $supplier = \App\Models\Supplier::withTrashed()->find($id);

        if (!$supplier) {
            return response()->json(['message' => '数据库里真的没有这个 ID'], 404);
        }

        // 彻底从数据库抹掉数据 (Force Delete)
        $supplier->products()->detach(); // 先断开关联
        $supplier->forceDelete();        // 强力删除，HeidiSQL 里的这行也会消失

        return response()->json(['message' => '供应商已永久删除'], 200);
    }
}
