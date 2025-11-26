<?php

namespace App\Actions\Products;

use App\Repositories\Contracts\ProductRepositoryInterface;

class UpdateProduct
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function handle(int $productId, array $data): bool
    {
        return $this->products->update($productId, $data);
    }
}

