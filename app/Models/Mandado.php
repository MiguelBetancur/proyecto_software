<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mandado extends Model
{
    protected $table = 'mandados';

    protected $fillable = [
        'user_id', 'tipo_mandado_id', 'origen_id', 'destino_id',
        'establecimiento_id', 'descripcion', 'estado',
        'confirmado_en', 'finalizado_en',
    ];

    protected $casts = [
        'confirmado_en' => 'datetime',
        'finalizado_en' => 'datetime',
    ];

    public function user()            { return $this->belongsTo(User::class, 'user_id'); }
    public function tipo()            { return $this->belongsTo(TipoMandado::class, 'tipo_mandado_id'); }
    public function origen()          { return $this->belongsTo(Ubicacion::class, 'origen_id'); }
    public function destino()         { return $this->belongsTo(Ubicacion::class, 'destino_id'); }
    public function establecimiento() { return $this->belongsTo(Establecimiento::class); }
    public function turno()           { return $this->hasOne(Turno::class); }
    public function simulaciones()    { return $this->hasMany(Simulacion::class); }

    /** Simulación en curso (robot trabajando en este mandado). */
    public function simulacionActiva()
    {
        return $this->hasOne(Simulacion::class)->whereNull('fin')->latestOfMany();
    }

    /** Robot asignado actualmente, o null si no tiene. */
    public function robotAsignado(): ?Robot
    {
        return $this->simulacionActiva()->first()?->robot;
    }
    public function notificaciones()  { return $this->hasMany(Notificacion::class); }

    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class)->orderBy('fecha')->orderBy('id');
    }
}
