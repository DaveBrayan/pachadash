<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursosCategory extends Model
{
    protected $table = 'recursos_categories';

    protected $fillable = [
        'slug',
        'name',
        'short_name',
        'icon',
        'color_theme',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
