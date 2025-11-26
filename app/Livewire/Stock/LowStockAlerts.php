<?php

namespace App\Livewire\Stock;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LowStockAlerts extends Component
{
    use AuthorizesRequests;

    public int $limit = 10;

    protected ProductRepositoryInterface $products;
    protected $listeners = ['refreshLowStockAlerts' => '$refresh'];

    public function boot(ProductRepositoryInterface $productRepository): void
    {
        $this->products = $productRepository;
    }

    public function render()
    {
        $this->authorize('viewAny', Product::class);

        return view('livewire.stock.low-stock-alerts', [
            'alerts' => $this->products->lowStock($this->limit),
        ]);
    }
}
