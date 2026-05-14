<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // 获取当前路由中的产品 ID
        $productId = $this->route('product')->id;

        return [
            'category_id'    => 'sometimes|required|exists:categories,id',
            'name'           => 'sometimes|required|string|max:255|unique:products,name,' . $productId,
            'price'          => 'sometimes|required|numeric|min:0',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'supplier_ids'   => 'sometimes|required|array',
            'supplier_ids.*' => 'exists:suppliers,id',
        ];
    }
}
