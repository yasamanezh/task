<?php

namespace App\Actions\Products;

use App\Repositories\Contracts\ProductRepositoryInterface;

class CreateProduct
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function handle(array $data)
    {
        return $this->products->create($data);
    }
}

