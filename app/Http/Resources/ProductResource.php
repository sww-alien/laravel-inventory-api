<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'price'          => $this->price,
            'stock_quantity' => $this->stock_quantity,
            // 调用我们定义的 Accessor
            'status_label'   => $this->product_status,
            'category'       => $this->category->name ?? 'N/A',
        ];
    }
}
