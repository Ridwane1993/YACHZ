<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'short_description', 'description',
        'price', 'compare_at_price', 'image_path', 'gallery', 'options', 'stock',
        'usages', 'highlights', 'dimensions', 'box_contents', 'assembly_video_url',
        'assembly_available', 'assembly_price', 'is_featured', 'is_demo', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'gallery' => 'array',
            'options' => 'array',
            'usages' => 'array',
            'highlights' => 'array',
            'assembly_available' => 'boolean',
            'assembly_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_demo' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function setups(): BelongsToMany
    {
        return $this->belongsToMany(Setup::class, 'setup_items')->withPivot('quantity')->withTimestamps();
    }
}
