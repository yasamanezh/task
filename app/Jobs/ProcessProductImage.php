<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProcessProductImage implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly int $productId,
        public readonly string $temporaryPath,
    ) {
    }

    public function handle(): void
    {
        $product = Product::find($this->productId);

        if (! $product) {
            return;
        }

        if (! Storage::disk('local')->exists($this->temporaryPath)) {
            return;
        }

        $tempAbsolutePath = storage_path('app/' . $this->temporaryPath);

        // Try to use Facade first (for intervention/image-laravel)
        if (class_exists(\Intervention\Image\Facades\Image::class)) {
            $image = \Intervention\Image\Facades\Image::make($tempAbsolutePath)->fit(800, 800);
        } else {
            // Fallback to ImageManager (v3 signature expects DriverInterface|string)
            $manager = new ImageManager(new Driver());
            $image = $manager->read($tempAbsolutePath)->cover(800, 800);
        }
        $fileName = Str::uuid() . '.jpg';
        $relativePath = 'product-images/' . $fileName;
        $publicPath = storage_path('app/public/' . $relativePath);

        // Ensure directory exists
        if (! is_dir(dirname($publicPath))) {
            mkdir(dirname($publicPath), 0755, true);
        }

        $image->save($publicPath, 90, 'jpg');

        $product->update(['image_path' => $relativePath]);

        Storage::disk('local')->delete($this->temporaryPath);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Product image processing failed', [
            'product_id' => $this->productId,
            'temporary_path' => $this->temporaryPath,
            'message' => $exception->getMessage(),
        ]);
    }
}

