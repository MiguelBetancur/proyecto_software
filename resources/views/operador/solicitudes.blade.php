@extends('layouts.panel')

@section('titulo', 'Centro de operaciones')

@section('panel')

<div class="panel-encabezado">

    <div>
        <span class="panel-etiqueta">
            PANEL DEL OPERADOR
        </span>

        <h1>Centro de operaciones</h1>

        <p>
            Supervisa y gestiona las solicitudes de mandaBot.
        </p>
    </div>

    <div class="panel-fecha">
        <i class="bi bi-calendar3"></i>
        {{ now()->format('d/m/Y') }}
    </div>

</div>

<div class="panel-banner">

    <div>
        <span class="banner-etiqueta">
            <i class="bi bi-activity"></i>
            CENTRO DE CONTROL
        </span>

        <h2>¡Hola, {{ auth()->user()->name }}!</h2>

        <p>
            Supervisa los mandados y robots asignados
            desde un solo lugar.
        </p>

        <span class="operador-conexion">
            <span class="punto-verde"></span>
            <span id="estado-conexion">Conectando...</span>
        </span>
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
        <span>Solicitudes activas</span>
        <strong id="stat-activas">0</strong>
        <small>Mandados no finalizados</small>
    </article>

    <article class="card estadistica-card">
        <div class="estadistica-icono icono-azul">
            <i class="bi bi-robot"></i>
        </div>
        <span>Asignadas</span>
        <strong id="stat-asignadas">0</strong>
        <small>Con robot asignado</small>
    </article>

    <article class="card estadistica-card">
        <div class="estadistica-icono icono-amarillo">
            <i class="bi bi-activity"></i>
        </div>
        <span>En ejecución</span>
        <strong id="stat-ejecucion">0</strong>
        <small>Servicios en ejecución</small>
    </article>

    <article class="card estadistica-card">
        <div class="estadistica-icono icono-exito">
            <i class="bi bi-check-circle"></i>
        </div>
        <span>Completadas</span>
        <strong id="stat-completadas">0</strong>
        <small>Finalizadas con éxito</small>
    </article>
    <article class="card estadistica-card">
    <div class="estadistica-icono icono-verde">
        <i class="bi bi-robot"></i>
    </div>

    <span>Robots disponibles</span>

    <strong id="stat-robots">— / —</strong>

    <small>Listos para nuevos mandados</small>
</article>

</div>

<!-- DISTRIBUCIÓN DE MANDADOS -->

<section class="card distribucion-panel">

    <div class="distribucion-encabezado">
        <h2>
            <i class="bi bi-pie-chart-fill"></i>
            Distribución de mandados
        </h2>

        <p>Resumen general de solicitudes por estado</p>
    </div>

    <div class="distribucion-grid">

        <div class="distribucion-grafica">
            <canvas id="grafica-mandados"></canvas>
        </div>

        <div class="distribucion-resumen">

            <div class="distribucion-dato">
                <span>Total de mandados</span>
                <strong id="grafica-total">0</strong>
            </div>

            <div class="distribucion-dato">
                <span>Tasa de finalización</span>
                <strong id="grafica-porcentaje">0%</strong>
            </div>

            <div class="distribucion-dato">
                <span>Mandados completados</span>
                <strong id="grafica-completados">0</strong>
            </div>

        </div>

    </div>

</section>
<!-- FLOTA DE ROBOTS -->

<section class="card flota-panel">

    <div class="flota-encabezado">
        <div>
            <h2>
                <i class="bi bi-robot"></i>
                Flota de robots
            </h2>

            <p>
                Monitoreo de disponibilidad y batería
            </p>
        </div>

        <span class="flota-contador" id="flota-contador">
            Cargando...
        </span>
    </div>

    <div class="flota-grid" id="flota-robots">
    </div>

</section>
<!-- SOLICITUDES -->

<div class="card">

    <div class="tabla-encabezado">

        <h2>Gestión de solicitudes</h2>

        <p>
            Consulta los mandados registrados en el sistema.
        </p>

    </div>

    <div class="operador-filtros">

        <div class="form-group">

            <label class="form-label" for="filtro-estado">
                Estado
            </label>

            <select id="filtro-estado" class="form-control">

                <option value="ACTIVOS">
                    Solicitudes activas
                </option>

                <option value="TODOS">
                    Todos los estados
                </option>

                @foreach($estados as $estado)

                    <option value="{{ $estado }}">
                        {{ ucfirst(strtolower(str_replace('_', ' ', $estado))) }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="form-group">

            <label class="form-label" for="filtro-tipo">
                Tipo de mandado
            </label>

            <select id="filtro-tipo" class="form-control">

                <option value="">Todos los tipos</option>

                @foreach($tipos as $tipo)

                    <option value="{{ $tipo->id }}">
                        {{ $tipo->nombre }}
                    </option>

                @endforeach

            </select>

        </div>

        <button type="button"
                id="actualizar-solicitudes"
                class="btn btn-primary">

            <i class="bi bi-arrow-clockwise"></i>
            Actualizar

        </button>

    </div>

    <div class="operador-info">

        <span id="total-resultados">
            Cargando solicitudes...
        </span>

        <small id="ultima-actualizacion"></small>

    </div>

    <div class="tabla-responsive">

        <table class="tabla-panel">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Robot</th>
                    <th>Fecha</th>
<th>Duración</th>
<th>Acciones</th>
                </tr>

            </thead>

            <tbody id="tabla-solicitudes"></tbody>

        </table>

    </div>

    <div id="solicitudes-vacias"
         class="estado-vacio"
         hidden>

        <div class="estado-vacio-icono">
            <i class="bi bi-inbox"></i>
        </div>

        <h3>No hay solicitudes</h3>

        <p>
            No se encontraron mandados con los filtros seleccionados.
        </p>

    </div>

</div>


<dialog id="modal-estado" class="modal-estado">

    <form id="form-estado">

        <div class="modal-encabezado">

            <div>
                <span class="panel-etiqueta">
                    GESTIÓN DE SOLICITUDES
                </span>

                <h2>Cambiar estado</h2>

                <p id="modal-mandado"></p>
            </div>

            <button type="button"
                    id="cerrar-modal"
                    class="modal-cerrar">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <div class="modal-cuerpo">

            <div class="modal-estado-actual">

                <span>Estado actual</span>

                <strong id="modal-estado-actual"></strong>

            </div>

            <div class="form-group">

                <label class="form-label" for="nuevo-estado">
                    Nuevo estado
                </label>

                <select id="nuevo-estado"
                        class="form-control"
                        required>
                </select>

            </div>

            <div class="form-group">

                <label class="form-label" for="observacion">
                    Observación
                </label>

                <textarea id="observacion"
                          class="form-control"
                          rows="4"
                          maxlength="500"
                          placeholder="Describe el motivo del cambio..."></textarea>

                <small class="text-muted">
                    Máximo 500 caracteres.
                </small>

            </div>

            <div id="modal-error"
                 class="alerta alerta-error"
                 hidden>
            </div>

        </div>

        <div class="modal-acciones">

            <button type="button"
                    id="cancelar-modal"
                    class="btn btn-outline">

                Cancelar

            </button>

            <button type="submit"
                    id="guardar-estado"
                    class="btn btn-primary">

                <i class="bi bi-check-circle"></i>
                Confirmar cambio

            </button>

        </div>

    </form>

</dialog>

<div id="alertas-operador"
     class="alertas-operador"
     aria-live="polite">
</div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/operador.js') }}"></script>

<script>
    iniciarPanelOperador(
        @json(route('operador.datos')),
        @json(route('login'))
    );
</script>

@endpush