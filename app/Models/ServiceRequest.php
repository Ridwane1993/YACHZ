<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = [
        'customer_name', 'phone', 'city', 'service_type', 'project_description', 'status', 'is_demo',
    ];

    protected function casts(): array
    {
        return ['is_demo' => 'boolean'];
    }
}
