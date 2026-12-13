@extends('layouts.app')

@section('titulo', 'Mi panel')

@section('contenido')

<div class="container" style="padding: 60px 0;">

    <div class="card">

        <div class="card-icono mb-2">
            <i class="bi bi-person-check"></i>
        </div>

        <h1>¡Hola, {{ auth()->user()->name }}!</h1>

        <p class="text-muted mt-1">
            Bienvenido a tu panel de mandaBot.
        </p>

        <hr style="margin: 25px 0; border: 0;
                   border-top: 1px solid #e2e8f0;">

        <p>
            <strong>Nombre:</strong>
            {{ auth()->user()->name }}
        </p>

        <p>
            <strong>Correo:</strong>
            {{ auth()->user()->email }}
        </p>

        <p>
            <strong>Rol:</strong>
            {{ auth()->user()->rol }}
        </p>

        <p class="text-primary mt-2">
            <i class="bi bi-check-circle-fill"></i>
            Has iniciado sesión correctamente.
        </p>

    </div>

</div>

@endsection