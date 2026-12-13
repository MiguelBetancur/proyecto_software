<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fila extends Model
{
    protected $table = 'filas';

    protected $fillable = [
        'establecimiento_id',
        'nombre',
        'activa',
    ];

    protected $casts = [
        'activa' => 'boolean',
    ];

    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }

    public function turnosPendientes()
    {
        return $this->turnos()
            ->where('estado', 'EN_ESPERA')
            ->orderBy('numero');
    }
}