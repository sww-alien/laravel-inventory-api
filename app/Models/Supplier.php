<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // 添加这一行，允许 name 字段被批量写入
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock_quantity'
    ];

    /**
     * 定义与 Product 的多对多关系
     */
    public function products(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
}