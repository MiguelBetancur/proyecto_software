<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Robot extends Model
{
    protected $table = 'robots';

    protected $fillable = [
        'nombre',
        'estado',
        'bateria',
    ];

    protected $casts = [
        'bateria' => 'integer',
    ];

    public function simulaciones()
    {
        return $this->hasMany(Simulacion::class);
    }

    public function estaDisponible(): bool
    {
        return $this->estado === 'DISPONIBLE';
    }

    public function reservar(): bool
    {
        $actualizados = self::whereKey($this->id)
            ->where('estado', 'DISPONIBLE')
            ->update(['estado' => 'OCUPADO']);

        $this->refresh();

        return $actualizados === 1;
    }

    public function liberar(): void
    {
        $this->update([
            'estado' => 'DISPONIBLE'
        ]);
    }
}