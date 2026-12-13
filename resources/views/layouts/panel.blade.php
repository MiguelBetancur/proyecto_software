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

            <span class="sidebar-pendiente">
                <i class="bi bi-plus-circle"></i>
                Nuevo mandado
            </span>

            <span class="sidebar-pendiente">
                <i class="bi bi-box-seam"></i>
                Mis mandados
            </span>

            <span class="sidebar-pendiente">
                <i class="bi bi-ticket-perforated"></i>
                Mis turnos
            </span>

            <span class="sidebar-pendiente">

                <i class="bi bi-bell"></i>
                Notificaciones

                @if(($notificacionesPendientes ?? 0) > 0)

                    <span class="sidebar-contador">
                        {{ $notificacionesPendientes }}
                    </span>

                @endif

            </span>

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

@endsection