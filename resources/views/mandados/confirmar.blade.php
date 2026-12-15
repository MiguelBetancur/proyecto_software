@extends('layouts.panel')

@section('titulo', 'Confirmar mandado')

@section('panel')

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">RESUMEN DE LA SOLICITUD</span>
        <h1>Confirmar mandado</h1>
        <p>Revisa los datos. El mandado solo se crea cuando confirmes.</p>
    </div>
</div>

<div class="card formulario-mandado">

    <dl class="resumen-mandado">
        <dt>Tipo de mandado</dt>
        <dd>{{ $tipo->nombre }}</dd>

        <dt>Origen</dt>
        <dd>{{ $origen->nombre }} ({{ $origen->direccion }})</dd>

        <dt>Destino</dt>
        <dd>{{ $destino->nombre }} ({{ $destino->direccion }})</dd>

        <dt>Descripción</dt>
        <dd>{{ $datos['descripcion'] }}</dd>
    </dl>

    <form action="{{ route('mandados.store') }}" method="POST">

        @csrf

        @foreach($datos as $campo => $valor)
            <input type="hidden" name="{{ $campo }}" value="{{ $valor }}">
        @endforeach

        <div class="acciones-formulario">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2"></i>
                Confirmar mandado
            </button>

            <button type="submit" name="corregir" value="1" class="btn btn-outline">
                <i class="bi bi-pencil"></i>
                Corregir
            </button>
        </div>

    </form>

</div>

@endsection
