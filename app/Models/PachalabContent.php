<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PachalabContent extends Model
{
    protected $table = 'pachalab_contents';

    protected $fillable = [
        'page',
        'key',
        'value',
    ];
}
