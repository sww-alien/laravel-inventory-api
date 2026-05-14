<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Accessor / Mutator
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;

// softdelete
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes; // 使用软删除

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock_quantity',
    ];

    protected function productStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->stock_quantity <= 0) return '无货';
                if ($this->stock_quantity < 10) return '库存紧张';
                return '供应充足';
            }
        );
    }

    // --- Mutator (修改器) ---
    // 确保存入数据库的价格永远保留两位小数，并去除多余符号
    protected function price(): Attribute
    {
        return Attribute::make(
            set: fn($value) => round((float) str_replace(',', '', $value), 2)
        );
    }

    // --- Eloquent Scope (作用域) ---
    // 封装“低库存”查询逻辑，方便在 Controller 中复用
    public function scopeLowStock(Builder $query, int $threshold = 10): void
    {
        $query->where('stock_quantity', '<', $threshold)
            ->where('stock_quantity', '>', 0);
    }

    // Requirement: Product belongsTo Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Requirement: Product belongsToMany Supplier
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class);
    }
}
