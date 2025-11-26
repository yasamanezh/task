<?php

namespace App\Repositories\Eloquent;

use App\Enums\StockMovementType;
use App\Events\LowStockAlertRaised;
use App\Models\Product;
use App\Models\StockMovement;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model
            ->newQuery()
            ->where('slug', $slug)
            ->first();
    }

    public function search(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with('category');

        if ($filters['category_id'] ?? null) {
            $query->where('category_id', $filters['category_id']);
        }

        if ($filters['status'] ?? null) {
            $query->where('status', $filters['status']);
        }

        if ($filters['q'] ?? null) {
            $query->where(function (Builder $builder) use ($filters) {
                $builder
                    ->where('name', 'like', '%' . $filters['q'] . '%')
                    ->orWhere('sku', 'like', '%' . $filters['q'] . '%');
            });
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    public function adjustStock(int $productId, int $quantity): Product
    {
        return DB::transaction(function () use ($productId, $quantity) {
            /** @var Product $product */
            $product = $this->model->newQuery()->lockForUpdate()->findOrFail($productId);

            $product->stock = max(0, $product->stock + $quantity);
            $product->save();

            StockMovement::create([
                'product_id' => $productId,
                'movement_type' => $quantity >= 0 ? StockMovementType::INBOUND : StockMovementType::OUTBOUND,
                'quantity' => abs($quantity),
                'reference' => 'manual-adjustment',
            ]);

            if ($product->isLowOnStock()) {
                event(new LowStockAlertRaised(
                    productId: $product->id,
                    name: $product->name,
                    stock: $product->stock,
                    threshold: $product->low_stock_threshold,
                ));
            }

            return $product;
        });
    }

    public function lowStock(int $limit = 10): Collection
    {
        return $this->model
            ->newQuery()
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->where('alerts_enabled', true)
            ->orderBy('stock')
            ->limit($limit)
            ->get();
    }
}

