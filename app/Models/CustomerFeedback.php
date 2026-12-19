<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerFeedback extends Model
{
    protected $table = 'customer_feedback';

    protected $fillable = [
        'order_id', 'product_id', 'type', 'customer_name', 'customer_email', 'phone', 'rating', 'message', 'media', 'status',
    ];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'media' => 'array'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
