<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProductRequest",
 *     required={"name","slug","sku","price","stock","low_stock_threshold","unit","status"},
 *     @OA\Property(property="name", type="string", example="محصول نمونه"),
 *     @OA\Property(property="slug", type="string", example="sample-product"),
 *     @OA\Property(property="sku", type="string", example="SKU-001"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="price", type="number", format="float", example=150000),
 *     @OA\Property(property="stock", type="integer", example=20),
     @OA\Property(property="low_stock_threshold", type="integer", example=5),
     @OA\Property(property="unit", type="string", example="عدد"),
     @OA\Property(property="status", type="string", example="active"),
     @OA\Property(property="alerts_enabled", type="boolean", example=true),
     @OA\Property(property="category_id", type="integer", nullable=true),
     @OA\Property(property="metadata", type="object"),
     @OA\Property(property="published_at", type="string", format="date-time")
 )
 */
class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug,' . $productId],
            'sku' => ['required', 'string', 'max:64', 'unique:products,sku,' . $productId],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:32'],
            'status' => ['required', 'in:draft,active,discontinued'],
            'alerts_enabled' => ['boolean'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'metadata' => ['nullable', 'array'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}

