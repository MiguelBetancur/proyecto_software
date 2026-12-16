@extends('layouts.panel')

@section('titulo', 'Mis mandados')

@section('panel')

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">HISTORIAL DE SOLICITUDES</span>
        <h1>Mis mandados</h1>
        <p>Consulta tus solicitudes y su estado.</p>
    </div>

    <a href="{{ route('mandados.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Nuevo mandado
    </a>
</div>

@if(session('exito'))
    <div class="alerta alerta-exito mb-3">{{ session('exito') }}</div>
@endif

@if(session('aviso'))
    <div class="alerta alerta-aviso mb-3">{{ session('aviso') }}</div>
@endif

<div class="card">

    <form action="{{ route('mandados.index') }}" method="GET" class="filtro-mandados">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-control">
            <option value="">Todos</option>
            @foreach($estados as $valor => $nombre)
                <option value="{{ $valor }}" @selected($estado === $valor)>{{ $nombre }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filtrar</button>
    </form>

    @if($mandados->isEmpty())

        <div class="estado-vacio">
            <div class="estado-vacio-icono"><i class="bi bi-inbox"></i></div>
            <h3>No hay mandados</h3>
        </div>

    @else

        <div class="tabla-responsive">
            <table class="tabla-panel">
                <thead>
                    <tr>
                        <th>Solicitud</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mandados as $mandado)
                        <tr>
                            <td>#{{ str_pad($mandado->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $mandado->tipo->nombre ?? 'Sin tipo' }}</td>
                            <td>{{ $mandado->confirmado_en?->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="estado-mandado estado-{{ strtolower($mandado->estado) }}">
                                    {{ \App\Services\EstadoMandadoService::nombre($mandado->estado) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('mandados.show', $mandado) }}">
                                    <i class="bi bi-eye"></i>
                                    Ver
                                </a>
                                ·
                                <a href="{{ route('mandados.historial', $mandado) }}">
                                    <i class="bi bi-clock-history"></i>
                                    Historial
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="paginacion">
            {{ $mandados->links('pagination::simple-default') }}
        </div>

    @endif

</div>

@endsection
