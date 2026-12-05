<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursosContent extends Model
{
    protected $table = 'recursos_contents';

    protected $fillable = [
        'page',
        'key',
        'value',
    ];
}
