<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class AdjustProductStock
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function handle(int $productId, int $quantity): Product
    {
        return $this->products->adjustStock($productId, $quantity);
    }
}

