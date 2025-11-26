<?php

namespace App\Actions\Stock;

use App\Repositories\Contracts\StockMovementRepositoryInterface;

class RecordStockMovement
{
    public function __construct(private readonly StockMovementRepositoryInterface $movements)
    {
    }

    public function handle(array $data)
    {
        return $this->movements->create($data);
    }
}

