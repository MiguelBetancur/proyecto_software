@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

    <div class="container" style="padding: 80px 0;">

        <div class="card text-center">

            <h1>Bienvenido a mandaBot</h1>

            <p class="text-muted mt-1">
                Tu tiempo importa.
                Nosotros hacemos el mandado.
            </p>

            <a href="{{ route('registro') }}"
               class="btn btn-primary mt-2">

                <i class="bi bi-robot"></i>
                Comenzar

            </a>

        </div>

    </div>

@endsection