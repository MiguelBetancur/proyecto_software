@extends('layouts.app')

@section('contenido')

<div class="panel-layout">

    <aside class="sidebar">

        <div class="sidebar-perfil">

            <div class="sidebar-avatar">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="sidebar-datos">

                <strong>{{ auth()->user()->name }}</strong>

                <small>
                    {{ ucfirst(strtolower(auth()->user()->rol)) }}
                </small>

            </div>

        </div>

        <span class="sidebar-etiqueta">
            MENU PRINCIPAL
        </span>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'activo' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                Mi panel

            </a>
            @if(auth()->user()->esCliente())
            <a href="{{ route('mandados.create') }}"
               class="{{ request()->routeIs('mandados.create') ? 'activo' : '' }}">

                <i class="bi bi-plus-circle"></i>
                Nuevo mandado

            </a>

            <a href="{{ route('mandados.index') }}"
               class="{{ request()->routeIs('mandados.index') ? 'activo' : '' }}">

                <i class="bi bi-box-seam"></i>
                Mis mandados

            </a>

            <span class="sidebar-pendiente">
                <i class="bi bi-ticket-perforated"></i>
                Mis turnos
            </span>

            @endif

        @if(auth()->user()->esOperador() || auth()->user()->esAdministrador())

            @if(Route::has('operador.solicitudes'))

                <a href="{{ route('operador.solicitudes') }}"
                class="{{ request()->routeIs('operador.*') ? 'activo' : '' }}">

                    <i class="bi bi-clipboard-data"></i>
                    Gestionar solicitudes

                </a>

            @endif

        @endif

            @php($noLeidas = auth()->user()->notificacionesNoLeidas()->count())

            <a href="{{ route('notificaciones.index') }}"
               class="{{ request()->routeIs('notificaciones.*') ? 'activo' : '' }}">

                <i class="bi bi-bell"></i>
                Notificaciones

                <span class="sidebar-contador"
                      id="contador-notificaciones"
                      @if($noLeidas === 0) hidden @endif>
                    {{ $noLeidas }}
                </span>

            </a>

            <span class="sidebar-etiqueta">
                MI CUENTA
            </span>

            <span class="sidebar-pendiente">
                <i class="bi bi-person-circle"></i>
                Mi perfil
            </span>

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button class="sidebar-salir"
                        type="submit">

                    <i class="bi bi-box-arrow-right"></i>
                    Cerrar sesión

                </button>

            </form>

        </nav>

        <div class="sidebar-inferior">

            <i class="bi bi-robot"></i>

            <div>
                <strong>mandaBot</strong>
                <small>Tu asistente virtual</small>
            </div>

        </div>

    </aside>

    <section class="panel-contenido">

        @yield('panel')

    </section>

</div>

@push('scripts')
<script>
    // SCRUM-30: el contador de notificaciones se actualiza cada 5 segundos sin recargar.
    (function () {
        const contador = document.getElementById('contador-notificaciones');
        if (!contador) return;

        setInterval(async function () {
            try {
                const respuesta = await fetch('{{ route('notificaciones.contador') }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (respuesta.status === 401 || respuesta.status === 419) {

                    window.location.href = "{{ route('login') }}";

                    return;
                }
                if (!respuesta.ok) return;
                const datos = await respuesta.json();
                contador.textContent = datos.no_leidas;
                contador.hidden = datos.no_leidas === 0;
            } catch (e) { /* sin conexión: se intenta de nuevo en 5 s */ }
        }, 5000);
    })();
</script>
@endpush

@endsection