@extends('layouts.panel')

@section('titulo', 'Notificaciones')

@section('panel')

<div class="panel-encabezado">
    <div>
        <span class="panel-etiqueta">CENTRO DE NOTIFICACIONES</span>
        <h1>Notificaciones</h1>
        <p>Aquí te avisamos cada vez que cambia el estado de tus mandados.</p>
    </div>

    @if($notificaciones->where('leida', false)->isNotEmpty())
        <form action="{{ route('notificaciones.leerTodas') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline">
                <i class="bi bi-check2-all"></i>
                Marcar todas como leídas
            </button>
        </form>
    @endif
</div>

@if(session('exito'))
    <div class="alerta alerta-exito mb-3">{{ session('exito') }}</div>
@endif

<div class="card">

    @if($notificaciones->isEmpty())

        <div class="estado-vacio">
            <div class="estado-vacio-icono">
                <i class="bi bi-bell-slash"></i>
            </div>
            <h3>No tienes notificaciones</h3>
            <p>Cuando tus mandados cambien de estado te avisaremos aquí.</p>
        </div>

    @else

        <ul class="lista-notificaciones">
            @foreach($notificaciones as $notificacion)
                <li class="notificacion {{ $notificacion->leida ? 'notificacion-leida' : 'notificacion-nueva' }}">

                    <div class="notificacion-icono">
                        <i class="bi {{ $notificacion->leida ? 'bi-bell' : 'bi-bell-fill' }}"></i>
                    </div>

                    <div class="notificacion-cuerpo">
                        <strong>{{ $notificacion->titulo }}</strong>
                        <p>{{ $notificacion->mensaje }}</p>
                        <small>
                            {{ $notificacion->fecha?->format('d/m/Y H:i') }}
                            @if($notificacion->mandado_id)
                                ·
                                <a href="{{ route('mandados.historial', $notificacion->mandado_id) }}">
                                    Ver historial del mandado
                                </a>
                            @endif
                        </small>
                    </div>

                    @unless($notificacion->leida)
                        <form action="{{ route('notificaciones.leer', $notificacion) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-pequeno" title="Marcar como leída">
                                <i class="bi bi-check2"></i>
                                Leída
                            </button>
                        </form>
                    @endunless

                </li>
            @endforeach
        </ul>

        <div class="paginacion">
            {{ $notificaciones->links('pagination::simple-default') }}
        </div>

    @endif

</div>

@endsection
