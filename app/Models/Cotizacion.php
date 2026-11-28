<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';

    protected $fillable = [
        'codigo',
        'tipo',
        'tipo_nombre',
        'cliente_nombre',
        'cliente_email',
        'cliente_telefono',
        'cliente_empresa',
        'departamento',
        'cargo',
        'total',
        'items',
        'detalles',
        'estado',
        'email_enviado',
    ];

    protected $casts = [
        'items' => 'array',
        'email_enviado' => 'boolean',
    ];
}
