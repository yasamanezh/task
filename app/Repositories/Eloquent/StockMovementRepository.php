<?php

namespace App\Repositories\Eloquent;

use App\Models\StockMovement;
use App\Repositories\Contracts\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockMovementRepository extends BaseRepository implements StockMovementRepositoryInterface
{
    public function __construct(StockMovement $model)
    {
        parent::__construct($model);
    }

    public function forProduct(int $productId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->where('product_id', $productId)
            ->orderByDesc('occurred_at')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
}

