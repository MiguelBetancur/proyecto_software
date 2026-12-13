@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')

<section class="auth-section">

    <div class="auth-container">

        <div class="auth-presentacion">

            <div class="auth-robot">
                <i class="bi bi-robot"></i>
            </div>

            <span class="auth-etiqueta">
                TU ASISTENTE VIRTUAL
            </span>

            <h1>Tu tiempo vale.<br>Nosotros hacemos el resto.</h1>

            <p>
                Gestiona tus mandados, solicita turnos
                y sigue el progreso de tus solicitudes
                desde un solo lugar.
            </p>

            <div class="auth-beneficios">

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Mandados inteligentes
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Turnos virtuales
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Seguimiento de solicitudes
                </div>

            </div>

        </div>

        <div class="auth-formulario">

            <div class="auth-encabezado">

                <div class="card-icono">
                    <i class="bi bi-person"></i>
                </div>

                <h2>¡Bienvenido de nuevo!</h2>

                <p>Ingresa a tu cuenta de mandaBot.</p>

            </div>

            <form action="{{ route('login.post') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label for="email" class="form-label">
                        Correo electrónico
                    </label>

                    <div class="input-icono">

                        <i class="bi bi-envelope"></i>

                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               placeholder="correo@ejemplo.com"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required
                               autofocus>

                    </div>

                    @error('email')
                        <span class="form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <div class="input-icono input-password">

                        <i class="bi bi-lock"></i>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Tu contraseña"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="password-toggle"
                                data-password-toggle="password"
                                aria-label="Mostrar contraseña">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    @error('password')
                        <span class="form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block btn-lg">

                    Iniciar sesión
                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <div class="auth-pie">

                ¿Todavía no tienes una cuenta?

                <a href="{{ route('registro') }}">
                    Regístrate aquí
                </a>

            </div>

        </div>

    </div>

</section>

@endsection