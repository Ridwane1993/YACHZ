<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Setup extends Model
{
    protected $fillable = ['name', 'slug', 'profile', 'description', 'discount_percent', 'image_path', 'is_demo', 'is_active'];

    protected function casts(): array
    {
        return ['discount_percent' => 'integer', 'is_demo' => 'boolean', 'is_active' => 'boolean'];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'setup_items')->withPivot('quantity')->withTimestamps();
    }
}
