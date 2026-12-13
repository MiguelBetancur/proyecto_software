<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'user_id',
        'mandado_id',
        'titulo',
        'mensaje',
        'leida',
        'fecha',
    ];

    protected $casts = [
        'leida' => 'boolean',
        'fecha' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mandado()
    {
        return $this->belongsTo(Mandado::class);
    }

    public function marcarComoLeida(): void
    {
        $this->update([
            'leida' => true
        ]);
    }
}