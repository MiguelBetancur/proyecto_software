@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<!-- PRESENTACION PRINCIPAL -->

<section class="hero">

    <div class="container hero-container">

        <div class="hero-contenido">

            <span class="hero-etiqueta">
                <i class="bi bi-stars"></i>
                TU ASISTENTE VIRTUAL
            </span>

            <h1>
                Recupera tu tiempo.
                <span>Nosotros hacemos tus mandados.</span>
            </h1>

            <p>
                Solicita mandados, reserva turnos virtuales
                y sigue el progreso de tus solicitudes
                desde una plataforma sencilla e inteligente.
            </p>

            <div class="hero-botones">

                @guest

                    <a href="{{ route('registro') }}"
                       class="btn btn-primary btn-lg">

                        Comenzar ahora
                        <i class="bi bi-arrow-right"></i>

                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-primary btn-lg">

                        Ir a mi panel
                        <i class="bi bi-arrow-right"></i>

                    </a>

                @endguest

                <a href="#como-funciona"
                   class="btn btn-outline btn-lg">

                    Cómo funciona

                </a>

            </div>

            <div class="hero-nota">

                <i class="bi bi-shield-check"></i>
                Prototipo académico de servicios automatizados.

            </div>

        </div>

        <div class="hero-visual">

            <div class="robot-circulo">

                <div class="robot-ilustracion">

                    <div class="robot-antena"></div>

                    <div class="robot-cabeza">

                        <div class="robot-pantalla">

                            <span class="robot-ojo"></span>
                            <span class="robot-ojo"></span>

                            <div class="robot-sonrisa"></div>

                        </div>

                    </div>

                    <div class="robot-cuerpo">
                        <span>MB</span>
                    </div>

                    <div class="robot-base"></div>

                </div>

            </div>

            <div class="robot-tarjeta robot-disponible">

                <span class="punto-verde"></span>

                Robot disponible

            </div>

            <div class="robot-tarjeta robot-progreso">

                <small>Mandado en proceso</small>

                <strong>75%</strong>

                <div class="barra-progreso">
                    <span></span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- SERVICIOS -->

<section class="seccion servicios">

    <div class="container">

        <div class="seccion-encabezado">

            <span class="seccion-etiqueta">
                NUESTROS SERVICIOS
            </span>

            <h2>Todo lo que necesitas, en un solo lugar</h2>

            <p>
                Una nueva forma de organizar tus actividades
                y aprovechar mejor tu tiempo.
            </p>

        </div>

        <div class="servicios-grid">

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h3>Gestión de mandados</h3>

                <p>
                    Solicita compras, entregas, trámites
                    y otros servicios desde nuestra plataforma.
                </p>

            </article>

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <h3>Turnos virtuales</h3>

                <p>
                    Solicita turnos en establecimientos
                    aliados y consulta tu posición en la fila.
                </p>

            </article>

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-geo-alt"></i>
                </div>

                <h3>Seguimiento de solicitudes</h3>

                <p>
                    Conoce el estado de tus mandados
                    durante cada etapa de su ejecución.
                </p>

            </article>

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-robot"></i>
                </div>

                <h3>Robots virtuales</h3>

                <p>
                    Simulamos la asignación y ejecución
                    automatizada de tus solicitudes.
                </p>

            </article>

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-bell"></i>
                </div>

                <h3>Notificaciones</h3>

                <p>
                    Recibe información sobre los cambios
                    importantes en tus mandados.
                </p>

            </article>

            <article class="card servicio-card">

                <div class="card-icono">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h3>Historial de actividad</h3>

                <p>
                    Consulta tus solicitudes anteriores
                    y conserva un registro de su actividad.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- COMO FUNCIONA -->

<section class="seccion funcionamiento" id="como-funciona">

    <div class="container">

        <div class="seccion-encabezado">

            <span class="seccion-etiqueta">
                SIMPLE Y RAPIDO
            </span>

            <h2>¿Cómo funciona mandaBot?</h2>

            <p>Tres pasos para comenzar.</p>

        </div>

        <div class="pasos-grid">

            <article class="paso">

                <div class="paso-numero">01</div>

                <i class="bi bi-person-plus paso-icono"></i>

                <h3>Crea tu cuenta</h3>

                <p>
                    Regístrate gratuitamente
                    e ingresa a tu panel personal.
                </p>

            </article>

            <article class="paso">

                <div class="paso-numero">02</div>

                <i class="bi bi-clipboard-check paso-icono"></i>

                <h3>Solicita un mandado</h3>

                <p>
                    Selecciona el servicio que necesitas
                    y confirma tu solicitud.
                </p>

            </article>

            <article class="paso">

                <div class="paso-numero">03</div>

                <i class="bi bi-activity paso-icono"></i>

                <h3>Sigue su progreso</h3>

                <p>
                    Consulta los estados de ejecución
                    hasta completar tu mandado.
                </p>

            </article>

        </div>

    </div>

</section>


<!-- LLAMADO A LA ACCION -->

<section class="seccion">

    <div class="container">

        <div class="cta">

            <i class="bi bi-robot"></i>

            <h2>Tu tiempo es demasiado valioso.</h2>

            <p>
                Descubre una nueva manera de gestionar
                tus mandados con mandaBot.
            </p>

            @guest

                <a href="{{ route('registro') }}"
                   class="btn btn-primary btn-lg">

                    Crear mi cuenta
                    <i class="bi bi-arrow-right"></i>

                </a>

            @else

                <a href="{{ route('dashboard') }}"
                   class="btn btn-primary btn-lg">

                    Ir a mi panel

                </a>

            @endguest

        </div>

    </div>

</section>

@endsection