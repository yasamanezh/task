<?php

namespace App\Actions\Products;

use App\Repositories\Contracts\ProductRepositoryInterface;

class DeleteProduct
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function handle(int $productId): bool
    {
        return $this->products->delete($productId);
    }
}

