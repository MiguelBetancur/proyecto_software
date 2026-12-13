@extends('layouts.app')

@section('titulo', 'Mi panel')

@section('contenido')

<div class="container" style="padding: 60px 0;">

    <div class="card">

        <div class="card-icono mb-2">
            <i class="bi bi-person-gear"></i>
        </div>

        <h1>¡Hola, {{ $usuario->name }}!</h1>

        <p class="text-muted mt-1">
            Bienvenido a mandaBot.
        </p>

        <p class="mt-2">
            <strong>Rol:</strong>
            {{ $usuario->rol }}
        </p>

        <p class="text-muted mt-2">
            El panel correspondiente a tu rol
            se encuentra en desarrollo.
        </p>

    </div>

</div>

@endsection