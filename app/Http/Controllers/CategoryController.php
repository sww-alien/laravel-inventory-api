<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 获取所有分类
    public function index()
    {
        return response()->json(Category::all());
    }

    // 创建新分类
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories|max:255',
        ]);

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
}