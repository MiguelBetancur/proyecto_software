<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mandado extends Model
{
    public function simulaciones()
    {
        return $this->hasMany(Simulacion::class);
    }
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class)
            ->orderBy('fecha')
            ->orderBy('id');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class);
    }
}
