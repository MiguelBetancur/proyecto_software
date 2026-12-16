@extends('layouts.panel')

@section('titulo', 'Mi panel')

@section('panel')

<div class="panel-encabezado">

    <div>

        <span class="panel-etiqueta">
            PANEL DEL CLIENTE
        </span>

        <h1>
            ¡Hola, {{ explode(' ', trim($usuario->name))[0] }}!
        </h1>

        <p>
            Bienvenido a tu centro de operaciones.
        </p>

    </div>

    <div class="panel-fecha">

        <i class="bi bi-calendar3"></i>

        {{ now()->format('d/m/Y') }}

    </div>

</div>


<!-- BANNER PRINCIPAL -->

<div class="panel-banner">

    <div>

        <span class="banner-etiqueta">
            <i class="bi bi-stars"></i>
            TU ASISTENTE VIRTUAL
        </span>

        <h2>¿Qué necesitas hacer hoy?</h2>

        <p>
            Deja tus mandados en nuestras manos
            y aprovecha mejor tu tiempo.
        </p>

        <a href="{{ route('mandados.create') }}" class="btn btn-banner">

            <i class="bi bi-plus-circle"></i>
            Nuevo mandado

        </a>

    </div>

    <div class="banner-robot">
        <i class="bi bi-robot"></i>
    </div>

</div>


<!-- ESTADISTICAS -->

<div class="estadisticas-grid">

    <article class="card estadistica-card">

        <div class="estadistica-icono icono-verde">
            <i class="bi bi-box-seam"></i>
        </div>

        <span>Total de mandados</span>

        <strong>{{ $totalMandados }}</strong>

        <small>Solicitudes realizadas</small>

    </article>

    <article class="card estadistica-card">

        <div class="estadistica-icono icono-azul">
            <i class="bi bi-clock-history"></i>
        </div>

        <span>En proceso</span>

        <strong>{{ $mandadosEnProceso }}</strong>

        <small>Solicitudes activas</small>

    </article>

    <article class="card estadistica-card">

        <div class="estadistica-icono icono-exito">
            <i class="bi bi-check-circle"></i>
        </div>

        <span>Completados</span>

        <strong>{{ $mandadosCompletados }}</strong>

        <small>Finalizados con éxito</small>

    </article>

    <article class="card estadistica-card">

        <div class="estadistica-icono icono-rojo">
            <i class="bi bi-x-circle"></i>
        </div>

        <span>Cancelados</span>

        <strong>{{ $mandadosCancelados }}</strong>

        <small>Solicitudes canceladas</small>

    </article>

</div>


<!-- ACCESOS RAPIDOS -->

<div class="panel-titulo">

    <h2>Accesos rápidos</h2>

    <p>Gestiona tus actividades desde aquí.</p>

</div>

<div class="accesos-grid">

    <div class="card acceso-card">

        <div class="card-icono">
            <i class="bi bi-plus-circle"></i>
        </div>

        <div>
            <h3>Solicitar mandado</h3>
            <p>Crea una nueva solicitud.</p>
            <a href="{{ route('mandados.create') }}">Solicitar ahora</a>
        </div>

    </div>

    <div class="card acceso-card">

        <div class="card-icono">
            <i class="bi bi-ticket-perforated"></i>
        </div>

        <div>
            <h3>Turnos virtuales</h3>
            <p>Consulta tus turnos.</p>
            <small>Próximamente</small>
        </div>

    </div>

    <div class="card acceso-card">

        <div class="card-icono">
            <i class="bi bi-bell"></i>
        </div>

        <div>
            <h3>Notificaciones</h3>

            <p>
                {{ $notificacionesPendientes }}
                pendientes de leer.
            </p>

            <a href="{{ route('notificaciones.index') }}">Ver notificaciones</a>
        </div>

    </div>

</div>


<!-- ULTIMOS MANDADOS -->

<div class="card mandados-recientes">

    <div class="tabla-encabezado">

        <div>

            <h2>Mis últimos mandados</h2>

            <p>
                Consulta tus solicitudes más recientes.
            </p>

        </div>

    </div>

    @if($ultimosMandados->isEmpty())

        <div class="estado-vacio">

            <div class="estado-vacio-icono">
                <i class="bi bi-inbox"></i>
            </div>

            <h3>Todavía no tienes mandados</h3>

            <p>
                Aquí aparecerán tus solicitudes
                cuando comiences a utilizar mandaBot.
            </p>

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

                    @foreach($ultimosMandados as $mandado)

                        <tr>

                            <td>
                                #{{ str_pad($mandado->id, 5, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                {{ $mandado->tipo->nombre ?? 'Sin tipo' }}
                            </td>

                            <td>
                                {{ $mandado->confirmado_en?->format('d/m/Y H:i') }}
                            </td>

                            <td>

                                <span class="estado-mandado estado-{{ strtolower($mandado->estado) }}">

                                    {{ ucfirst(strtolower(str_replace('_', ' ', $mandado->estado))) }}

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

    @endif

</div>

@endsection