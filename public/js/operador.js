function iniciarPanelOperador(url, loginUrl) {

    const tabla = document.getElementById('tabla-solicitudes');
    const filtroEstado = document.getElementById('filtro-estado');
    const filtroTipo = document.getElementById('filtro-tipo');
    const vacio = document.getElementById('solicitudes-vacias');
    const conexion = document.getElementById('estado-conexion');

    let cargando = false;
    let pendiente = false;

    function agregarCelda(fila, contenido) {

        const celda = document.createElement('td');

        celda.textContent = contenido ?? '—';

        fila.appendChild(celda);

        return celda;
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

            mostrarMandados(datos.mandados);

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