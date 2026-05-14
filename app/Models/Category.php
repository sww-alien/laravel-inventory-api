<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// softdelete
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
     use HasFactory;
     
    // 允许批量赋值的字段，对应你迁移文件里的 name
    protected $fillable = ['name'];

    /**
     * Requirement: Product belongsTo Category
     * 这里的反向关联是一个 Category 拥有多个 Products
     */
    public function products(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Product::class);
    }
}
