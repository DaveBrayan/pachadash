<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursosCoupon extends Model
{
    protected $table = 'recursos_coupons';

    protected $fillable = [
        'code',
        'label',
        'discount_type',
        'discount_value',
        'min_purchase_bob',
        'max_uses',
        'used_count',
        'per_user_limit',
        'scope_type',
        'scope_categories',
        'scope_products',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'min_purchase_bob' => 'float',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'per_user_limit' => 'integer',
            'scope_categories' => 'array',
            'scope_products' => 'array',
            'starts_at' => 'date:Y-m-d',
            'expires_at' => 'date:Y-m-d',
            'is_active' => 'boolean',
        ];
    }
}
