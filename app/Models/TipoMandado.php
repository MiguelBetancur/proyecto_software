<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoMandado extends Model
{
    protected $table = 'tipos_mandado';

    protected $fillable = [
        'nombre',
        'descripcion',
        'requiere_traslado',
        'activo',
    ];

    protected $casts = [
        'requiere_traslado' => 'boolean',
        'activo' => 'boolean',
    ];
}