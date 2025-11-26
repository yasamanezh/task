<?php

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'low_stock_threshold',
        'unit',
        'status',
        'alerts_enabled',
        'image_path',
        'metadata',
        'published_at',
        'category_id',
    ];

    protected $casts = [
        'metadata' => 'array',
        'alerts_enabled' => 'boolean',
        'price' => 'decimal:2',
        'published_at' => 'datetime',
        'status' => ProductStatus::class,
    ];

    protected $appends = [
        'image_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowOnStock(): bool
    {
        return $this->alerts_enabled && $this->stock <= $this->low_stock_threshold;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
