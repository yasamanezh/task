<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockAlertRaised implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly int $productId,
        public readonly string $name,
        public readonly int $stock,
        public readonly int $threshold,
    ) {
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('stock-alerts');
    }

    public function broadcastAs(): string
    {
        return 'LowStockAlertRaised';
    }

    public function broadcastWith(): array
    {
        return [
            'product_id' => $this->productId,
            'name' => $this->name,
            'stock' => $this->stock,
            'threshold' => $this->threshold,
        ];
    }
}

