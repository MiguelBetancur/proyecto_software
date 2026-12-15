@extends('layouts.panel')

@section('titulo', 'Historial del mandado #' . $mandado->id)

@section('panel')

@php($nombre = fn ($estado) => \App\Services\EstadoMandadoService::nombre($estado))

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">HISTORIAL DE ESTADOS</span>
        <h1>Mandado #{{ str_pad($mandado->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <p>
            {{ $mandado->tipo->nombre ?? 'Sin tipo' }}
            · Cliente: {{ $mandado->user->name ?? '—' }}
        </p>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-outline">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>
</div>

<div class="historial-resumen">
    <article class="card">
        <span>Estado actual</span>
        <span class="estado-mandado estado-{{ strtolower($mandado->estado) }}">
            {{ $nombre($mandado->estado) }}
        </span>
    </article>
    <article class="card">
        <span>{{ $robotActivo || !$robot ? 'Robot asignado' : 'Robot que lo atendió' }}</span>
        <strong>
            <i class="bi bi-robot"></i>
            {{ $robot->nombre ?? 'Sin asignar' }}
        </strong>
    </article>
    <article class="card">
        <span>Última actualización</span>
        <strong>{{ $mandado->updated_at?->format('d/m/Y H:i:s') }}</strong>
    </article>
</div>

<div class="card">

    <div class="tabla-encabezado">
        <div>
            <h2>Cambios de estado</h2>
            <p>En orden cronológico. Este registro es de solo lectura.</p>
        </div>
    </div>

    @if($cambios->isEmpty())
        <div class="estado-vacio">
            <div class="estado-vacio-icono"><i class="bi bi-clock-history"></i></div>
            <h3>Sin cambios registrados</h3>
        </div>
    @else
        <ol class="linea-tiempo">
            @foreach($cambios as $cambio)
                <li>
                    <span class="linea-punto estado-{{ strtolower($cambio->estado_nuevo) }}"></span>
                    <div>
                        <div class="linea-estados">
                            @if($cambio->estado_anterior)
                                <span class="estado-mandado estado-{{ strtolower($cambio->estado_anterior) }}">
                                    {{ $nombre($cambio->estado_anterior) }}
                                </span>
                                <i class="bi bi-arrow-right"></i>
                            @endif
                            <span class="estado-mandado estado-{{ strtolower($cambio->estado_nuevo) }}">
                                {{ $nombre($cambio->estado_nuevo) }}
                            </span>
                        </div>
                        <small>
                            <i class="bi bi-calendar3"></i>
                            {{ $cambio->fecha?->format('d/m/Y H:i:s') }}
                            ·
                            <i class="bi bi-person"></i>
                            @if($cambio->usuario)
                                {{ $cambio->usuario->name }}
                                ({{ ucfirst(strtolower($cambio->usuario->rol)) }})
                            @else
                                Sistema
                            @endif
                        </small>
                        @if($cambio->observacion)
                            <p>{{ $cambio->observacion }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    @endif

</div>

@endsection
