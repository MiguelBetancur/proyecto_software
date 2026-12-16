@extends('layouts.panel')

@section('titulo', 'Mandado #' . $mandado->id)

@section('panel')

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">DETALLE DEL MANDADO</span>
        <h1>Mandado #{{ str_pad($mandado->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <p>{{ $mandado->tipo->nombre ?? 'Sin tipo' }}</p>
    </div>

    <a href="{{ route('mandados.index') }}" class="btn btn-outline">
        <i class="bi bi-arrow-left"></i>
        Mis mandados
    </a>
</div>

@if(session('exito'))
    <div class="alerta alerta-exito mb-3">{{ session('exito') }}</div>
@endif

@if(session('aviso'))
    <div class="alerta alerta-aviso mb-3">{{ session('aviso') }}</div>
@endif

<div class="historial-resumen">
    <article class="card">
        <span>Estado actual</span>
        <span class="estado-mandado estado-{{ strtolower($mandado->estado) }}">
            {{ \App\Services\EstadoMandadoService::nombre($mandado->estado) }}
        </span>
    </article>
    <article class="card">
        <span>Robot asignado</span>
        <strong>
            <i class="bi bi-robot"></i>
            {{ $mandado->robotAsignado()?->nombre ?? 'Sin asignar' }}
        </strong>
    </article>
    <article class="card">
        <span>Última actualización</span>
        <strong>{{ $mandado->updated_at?->format('d/m/Y H:i:s') }}</strong>
    </article>
</div>

<div class="card formulario-mandado">

    <dl class="resumen-mandado">
        <dt>Origen</dt>
        <dd>{{ $mandado->origen->nombre }} ({{ $mandado->origen->direccion }})</dd>

        <dt>Destino</dt>
        <dd>{{ $mandado->destino->nombre }} ({{ $mandado->destino->direccion }})</dd>

        <dt>Descripción</dt>
        <dd>{{ $mandado->descripcion }}</dd>

        <dt>Solicitado el</dt>
        <dd>{{ $mandado->confirmado_en?->format('d/m/Y H:i') }}</dd>
    </dl>

    <a href="{{ route('mandados.historial', $mandado) }}" class="btn btn-outline">
        <i class="bi bi-clock-history"></i>
        Ver historial de estados
    </a>

</div>

@if($puedeCancelar)
    <div class="card formulario-mandado cancelar-mandado">

        <form action="{{ route('mandados.cancelar', $mandado) }}"
              method="POST"
              onsubmit="return confirm('¿Seguro que quieres cancelar este mandado?')">

            @csrf

            <div class="form-group">
                <label for="motivo" class="form-label">Motivo de la cancelación (opcional)</label>
                <input type="text"
                       name="motivo"
                       id="motivo"
                       class="form-control"
                       maxlength="255"
                       value="{{ old('motivo') }}">
                @error('motivo')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-x-circle"></i>
                Cancelar mandado
            </button>

        </form>

    </div>
@endif

@endsection
