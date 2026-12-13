<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simulacion extends Model
{
    protected $table = 'simulaciones';

    protected $fillable = [
        'robot_id',
        'mandado_id',
        'progreso',
        'inicio',
        'fin',
    ];

    protected $casts = [
        'progreso' => 'integer',
        'inicio' => 'datetime',
        'fin' => 'datetime',
    ];

    public function robot()
    {
        return $this->belongsTo(Robot::class);
    }

    public function mandado()
    {
        return $this->belongsTo(Mandado::class);
    }

    public function estaFinalizada(): bool
    {
        return $this->fin !== null;
    }
}