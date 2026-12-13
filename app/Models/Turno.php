<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $table = 'turnos';

    protected $fillable = [
        'fila_id',
        'mandado_id',
        'numero',
        'estado',
        'asignado_en',
        'atendido_en',
    ];

    protected $casts = [
        'asignado_en' => 'datetime',
        'atendido_en' => 'datetime',
    ];

    public function fila()
    {
        return $this->belongsTo(Fila::class);
    }

    public function mandado()
    {
        return $this->belongsTo(Mandado::class);
    }

    public function posicionActual(): int
    {
        if ($this->estado !== 'EN_ESPERA') {
            return 0;
        }

        return Turno::where('fila_id', $this->fila_id)
            ->where('estado', 'EN_ESPERA')
            ->where('numero', '<', $this->numero)
            ->count() + 1;
    }
    public function turno()
    {
        return $this->hasOne(Turno::class);
    }
}