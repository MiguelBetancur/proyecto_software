<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialEstado extends Model
{
    protected $table = 'historial_estados';

    protected $fillable = [
        'mandado_id',
        'user_id',
        'estado_anterior',
        'estado_nuevo',
        'observacion',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function mandado()
    {
        return $this->belongsTo(Mandado::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}