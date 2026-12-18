<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'public_token', 'order_number', 'customer_name', 'customer_email', 'phone', 'whatsapp_phone',
        'city', 'district', 'delivery_zone_id', 'landmark', 'payment_method', 'cod_payment_type', 'payment_status', 'payment_received_at', 'delivered_at',
        'is_outside_coverage', 'delivery_quote_confirmed', 'internal_note', 'courier_name', 'courier_phone', 'courier_id', 'courier_access_token', 'delivery_proof_path', 'status', 'subtotal', 'discount_amount', 'delivery_fee', 'total', 'is_demo', 'stock_reserved_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'delivery_fee' => 'integer',
            'total' => 'integer',
            'is_demo' => 'boolean',
            'is_outside_coverage' => 'boolean',
            'delivery_quote_confirmed' => 'boolean',
            'stock_reserved_at' => 'datetime',
            'payment_received_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryZone(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function courier(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }
}
