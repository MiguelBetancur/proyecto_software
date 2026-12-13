<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'politica_aceptada',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function mandados()
    {
        return $this->hasMany(Mandado::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'politica_aceptada' => 'boolean',
            'bloqueado_hasta' => 'datetime',
            'fallos' => 'integer',
        ];
    }

    public function esCliente(): bool
    {
        return $this->rol === 'CLIENTE';
    }

    public function esAdministrador(): bool
    {
        return $this->rol === 'ADMINISTRADOR';
    }

    public function esOperador(): bool
    {
        return $this->rol === 'OPERADOR';
    }

    public function esEstablecimiento(): bool
    {
        return $this->rol === 'ESTABLECIMIENTO_ALIADO';
    }

    public function estaBloqueado(): bool
    {
        return $this->bloqueado_hasta !== null
            && $this->bloqueado_hasta->isFuture();
    }

    public function notificaciones()
{
    return $this->hasMany(Notificacion::class);
}

public function notificacionesNoLeidas()
{
    return $this->notificaciones()
        ->where('leida', false);
}

public function cambiosDeEstado()
{
    return $this->hasMany(HistorialEstado::class);
}
}