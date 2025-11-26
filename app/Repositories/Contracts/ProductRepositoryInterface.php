<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface extends BaseRepositoryInterface
{
    public function findBySlug(string $slug): ?Product;

    public function search(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function adjustStock(int $productId, int $quantity): Product;

    public function lowStock(int $limit = 10): Collection;
}

