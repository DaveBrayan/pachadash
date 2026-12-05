<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursosProduct extends Model
{
    protected $table = 'recursos_products';

    protected $fillable = [
        'slug',
        'category_slug',
        'category_label',
        'title',
        'subtitle',
        'badge',
        'featured',
        'is_top_seller',
        'is_active',
        'files_info',
        'format_label',
        'size_label',
        'price_bob',
        'old_price_bob',
        'discount_text',
        'features',
        'gallery',
        'modules',
        'folders',
        'bonus',
        'sort_order',
        'created_by_id',
        'created_by_name',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'is_top_seller' => 'boolean',
            'is_active' => 'boolean',
            'price_bob' => 'float',
            'old_price_bob' => 'float',
            'features' => 'array',
            'gallery' => 'array',
            'modules' => 'array',
            'folders' => 'array',
            'bonus' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
