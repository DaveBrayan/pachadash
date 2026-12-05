<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursosDiscount extends Model
{
    protected $table = 'recursos_discounts';

    protected $fillable = [
        'name',
        'badge_label',
        'discount_type',
        'discount_value',
        'target_type',
        'target_categories',
        'target_products',
        'starts_at',
        'ends_at',
        'is_active',
        'applied_count',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'target_categories' => 'array',
            'target_products' => 'array',
            'starts_at' => 'date:Y-m-d',
            'ends_at' => 'date:Y-m-d',
            'is_active' => 'boolean',
            'applied_count' => 'integer',
        ];
    }
}
