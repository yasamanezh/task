<?php

namespace App\Actions\Products;

use App\Jobs\ProcessProductImage;
use App\Models\Product;
use Illuminate\Contracts\Bus\Dispatcher;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class QueueProductImageProcessing
{
    public function __construct(private readonly Dispatcher $dispatcher)
    {
    }

    public function handle(Product $product, TemporaryUploadedFile $file): void
    {
        $temporaryPath = $file->store('tmp/product-images');

        $this->dispatcher->dispatch(new ProcessProductImage(
            productId: $product->id,
            temporaryPath: $temporaryPath,
        ));
    }
}

