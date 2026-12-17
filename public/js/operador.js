function iniciarPanelOperador(url, loginUrl) {

    const tabla = document.getElementById('tabla-solicitudes');
    const filtroEstado = document.getElementById('filtro-estado');
    const filtroTipo = document.getElementById('filtro-tipo');
    const vacio = document.getElementById('solicitudes-vacias');
    const conexion = document.getElementById('estado-conexion');

    const modal = document.getElementById('modal-estado');
const formulario = document.getElementById('form-estado');
const selectorEstado = document.getElementById('nuevo-estado');
const observacion = document.getElementById('observacion');
const errorModal = document.getElementById('modal-error');
const guardarEstado = document.getElementById('guardar-estado');
let graficaMandados = null;
let mandadoSeleccionado = null;

function abrirModal(mandado) {

    mandadoSeleccionado = mandado;

    formulario.reset();

    errorModal.hidden = true;

    document.getElementById('modal-mandado').textContent =
        '#' + String(mandado.id).padStart(5, '0')
        + ' · ' + mandado.tipo;

    document.getElementById('modal-estado-actual').textContent =
        mandado.estado.replaceAll('_', ' ');

    selectorEstado.replaceChildren();

    mandado.transiciones.forEach(estado => {

        const opcion = document.createElement('option');

        opcion.value = estado;

        opcion.textContent = estado.replaceAll('_', ' ');

        selectorEstado.appendChild(opcion);

    });

    modal.showModal();
}

document.getElementById('cerrar-modal')
    .addEventListener('click', () => modal.close());

document.getElementById('cancelar-modal')
    .addEventListener('click', () => modal.close());

formulario.addEventListener('submit', async function (evento) {

    evento.preventDefault();

    if (!mandadoSeleccionado) return;

    guardarEstado.disabled = true;

    errorModal.hidden = true;

    try {

        const respuesta = await fetch(
            mandadoSeleccionado.url_cambiar_estado,
            {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },

                body: JSON.stringify({
                    estado: selectorEstado.value,
                    observacion: observacion.value
                })
            }
        );

        if (
            respuesta.status === 401 ||
            respuesta.status === 419
        ) {
            window.location.href = loginUrl;
            return;
        }

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(
                datos.message || 'No se pudo actualizar el estado.'
            );
        }

        modal.close();

        await actualizar();

    } catch (error) {

        errorModal.textContent = error.message;

        errorModal.hidden = false;

    } finally {

        guardarEstado.disabled = false;

    }

});

    let cargando = false;
    let pendiente = false;

    let ultimoMandadoId = null;

function detectarNuevasSolicitudes(solicitudes) {

    const ultimoId = Math.max(
        0,
        ...solicitudes.map(m => Number(m.id))
    );

    if (ultimoMandadoId === null) {
        ultimoMandadoId = ultimoId;
        return;
    }

    const nuevas = solicitudes
        .filter(m => Number(m.id) > ultimoMandadoId)
        .sort((a, b) => a.id - b.id);

    nuevas.forEach(mandado => {
        mostrarAlertaSolicitud(mandado);
    });

    ultimoMandadoId = Math.max(
        ultimoMandadoId,
        ultimoId
    );
}

function mostrarAlertaSolicitud(mandado) {

    const contenedor = document.getElementById(
        'alertas-operador'
    );

    const alerta = document.createElement('article');

    alerta.className = 'alerta-solicitud';

    alerta.innerHTML = `
        <div class="alerta-solicitud-icono">
            <i class="bi bi-bell-fill"></i>
        </div>

        <div class="alerta-solicitud-contenido">
            <strong>Nueva solicitud recibida</strong>
            <span class="alerta-mandado"></span>
            <p class="alerta-cliente"></p>
        </div>

        <button type="button"
                class="alerta-cerrar"
                aria-label="Cerrar notificación">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="alerta-progreso"></div>
    `;

    alerta.querySelector('.alerta-mandado').textContent =
        '#' + String(mandado.id).padStart(5, '0')
        + ' · ' + (mandado.tipo ?? 'Mandado');

    alerta.querySelector('.alerta-cliente').textContent =
        'Cliente: ' + (mandado.cliente ?? 'Sin nombre');

    alerta.querySelector('.alerta-cerrar')
        .addEventListener('click', () => alerta.remove());

    contenedor.appendChild(alerta);

    setTimeout(() => alerta.remove(), 6000);
}
    function agregarCelda(fila, contenido) {

        const celda = document.createElement('td');

        celda.textContent = contenido ?? '—';

        fila.appendChild(celda);

        return celda;
    }
    function mostrarRobots(robots) {

    const contenedor = document.getElementById('flota-robots');

    contenedor.replaceChildren();

    const disponibles = robots.filter(
        robot => robot.estado === 'DISPONIBLE'
    ).length;

    document.getElementById('flota-contador').textContent =
        disponibles + ' de ' + robots.length + ' disponibles';

    robots.forEach(robot => {

        const tarjeta = document.createElement('article');

        const bateria = Math.max(
            0, Math.min(100, Number(robot.bateria) || 0)
        );

        const estado = robot.estado === 'DISPONIBLE'
            ? 'disponible'
            : robot.estado === 'OCUPADO'
                ? 'ocupado'
                : 'fuera-servicio';

        const colorBateria = bateria <= 20
            ? 'bateria-baja'
            : bateria <= 50
                ? 'bateria-media'
                : 'bateria-alta';

        tarjeta.className = 'robot-card ' + estado;

        tarjeta.innerHTML = `
            <div class="robot-encabezado">
                <div class="robot-icono">
                    <i class="bi bi-robot"></i>
                </div>

                <strong class="robot-nombre"></strong>
            </div>

            <span class="robot-estado"></span>

            <div class="robot-bateria-info">
                <span>
                    <i class="bi bi-battery-half"></i>
                    Batería
                </span>

                <strong>${bateria}%</strong>
            </div>

            <div class="robot-bateria-barra">
                <div class="${colorBateria}"
                     style="width: ${bateria}%">
                </div>
            </div>
        `;

        tarjeta.querySelector('.robot-nombre').textContent =
            robot.nombre;

        tarjeta.querySelector('.robot-estado').textContent =
            robot.estado.replaceAll('_', ' ');

        contenedor.appendChild(tarjeta);

    });

}
function formatearDuracion(segundos) {

    const dias = Math.floor(segundos / 86400);

    const horas = Math.floor(
        (segundos % 86400) / 3600
    );

    const minutos = Math.floor(
        (segundos % 3600) / 60
    );

    const restantes = segundos % 60;

    if (dias > 0) {
        return `${dias} d ${horas} h`;
    }

    if (horas > 0) {
        return `${horas} h ${minutos} min`;
    }

    if (minutos > 0) {
        return `${minutos} min ${restantes} s`;
    }

    return `${restantes} s`;
}
function mostrarDistribucion(distribucion) {

    const estados = [
        'SOLICITADO',
        'ASIGNADO',
        'EN_CAMINO',
        'EN_EJECUCION',
        'COMPLETADO',
        'CANCELADO',
        'RECHAZADO'
    ];

    const etiquetas = [
        'Solicitados',
        'Asignados',
        'En camino',
        'En ejecución',
        'Completados',
        'Cancelados',
        'Rechazados'
    ];

    const colores = [
        '#94a3b8',
        '#3b82f6',
        '#8b5cf6',
        '#f59e0b',
        '#10b981',
        '#64748b',
        '#ef4444'
    ];

    const cantidades = estados.map(
        estado => Number(distribucion[estado] ?? 0)
    );

    const total = cantidades.reduce(
        (acumulado, cantidad) => acumulado + cantidad,
        0
    );

    const completados = Number(
        distribucion.COMPLETADO ?? 0
    );

    const porcentaje = total > 0
        ? (completados / total * 100).toFixed(1)
        : 0;

    document.getElementById('grafica-total')
        .textContent = total;

    document.getElementById('grafica-completados')
        .textContent = completados;

    document.getElementById('grafica-porcentaje')
        .textContent = porcentaje + '%';

    if (typeof Chart === 'undefined') {
        return;
    }

    const canvas = document.getElementById(
        'grafica-mandados'
    );

    if (graficaMandados) {

        graficaMandados.data.datasets[0].data =
            cantidades;

        graficaMandados.update('none');

        return;
    }

    graficaMandados = new Chart(canvas, {

        type: 'doughnut',

        data: {
            labels: etiquetas,

            datasets: [{
                data: cantidades,
                backgroundColor: colores,
                borderWidth: 0,
                hoverOffset: 8
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        padding: 16,

                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
}

    function mostrarMandados(mandados) {

        tabla.replaceChildren();

        vacio.hidden = mandados.length !== 0;

        document.getElementById('total-resultados').textContent =
            `${mandados.length} solicitudes encontradas`;

        mandados.forEach(mandado => {

            const fila = document.createElement('tr');

            agregarCelda(
                fila,
                '#' + String(mandado.id).padStart(5, '0')
            );

            agregarCelda(fila, mandado.cliente);
            agregarCelda(fila, mandado.tipo);

            const celdaEstado = agregarCelda(fila, '');

            const estado = document.createElement('span');

            estado.className =
                'estado-mandado estado-' +
                mandado.estado.toLowerCase();

            estado.textContent =
                mandado.estado.replaceAll('_', ' ');

            celdaEstado.appendChild(estado);

            agregarCelda(
                fila,
                mandado.robot ?? 'Sin asignar'
            );

            agregarCelda(fila, mandado.fecha);
            const celdaDuracion = agregarCelda(
    fila,
    formatearDuracion(mandado.duracion)
);

celdaDuracion.classList.add('duracion-mandado');

            const acciones = agregarCelda(fila, '');

            const historial = document.createElement('a');

            historial.href = mandado.historial;
            historial.className = 'btn btn-historial';
            historial.title = 'Consultar historial';

            const icono = document.createElement('i');

            icono.className = 'bi bi-clock-history';

            historial.appendChild(icono);

            historial.appendChild(
                document.createTextNode(' Historial')
            );

            acciones.appendChild(historial);
            if (mandado.transiciones?.length > 0) {

    const botonEstado = document.createElement('button');

    botonEstado.type = 'button';

    botonEstado.className = 'btn btn-cambiar-estado';

    const iconoEstado = document.createElement('i');

    iconoEstado.className = 'bi bi-pencil-square';

    botonEstado.appendChild(iconoEstado);

    botonEstado.appendChild(
        document.createTextNode(' Cambiar estado')
    );

    botonEstado.addEventListener('click', () => {
        abrirModal(mandado);
    });

    acciones.appendChild(botonEstado);

}
            tabla.appendChild(fila);

        });
    }

    async function actualizar() {

        if (cargando) {
            pendiente = true;
            return;
        }

        cargando = true;

        const parametros = new URLSearchParams({
            estado: filtroEstado.value,
            tipo: filtroTipo.value
        });

        try {

            const respuesta = await fetch(
                `${url}?${parametros.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                }
            );

            if (
                respuesta.status === 401 ||
                respuesta.status === 419
            ) {
                window.location.href = loginUrl;
                return;
            }

            if (!respuesta.ok) {
                throw new Error('Error al consultar solicitudes');
            }

            const datos = await respuesta.json();

            document.getElementById('stat-activas').textContent =
                datos.estadisticas.activas;

            document.getElementById('stat-asignadas').textContent =
                datos.estadisticas.asignadas;

            document.getElementById('stat-ejecucion').textContent =
                datos.estadisticas.en_ejecucion;

            document.getElementById('stat-completadas').textContent =
                datos.estadisticas.completadas;
                document.getElementById('stat-robots').textContent =
    datos.estadisticas.robots_disponibles +
    ' / ' +
    datos.estadisticas.robots_totales;

            mostrarMandados(datos.mandados);
            mostrarDistribucion(datos.distribucion);
            detectarNuevasSolicitudes(datos.ultimas_solicitudes);
            mostrarRobots(datos.robots);
            conexion.textContent = 'Sistema conectado';

            document.getElementById('ultima-actualizacion').textContent =
                'Última actualización: ' +
                new Date().toLocaleTimeString('es-CO');

        } catch (error) {

            conexion.textContent = 'Error de conexión';

            console.error(error);

        } finally {

            cargando = false;

            if (pendiente) {
                pendiente = false;
                actualizar();
            }

        }
    }

    filtroEstado.addEventListener('change', actualizar);

    filtroTipo.addEventListener('change', actualizar);

    document
        .getElementById('actualizar-solicitudes')
        .addEventListener('click', actualizar);

    actualizar();

    setInterval(actualizar, 5000);
}