@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')

<section class="auth-section">

    <div class="auth-container">

        <div class="auth-presentacion">

            <div class="auth-robot">
                <i class="bi bi-robot"></i>
            </div>

            <span class="auth-etiqueta">
                BIENVENIDO A MANDABOT
            </span>

            <h1>Menos esperas.<br>Más tiempo para ti.</h1>

            <p>
                Crea tu cuenta y descubre una nueva
                manera de gestionar tus mandados.
            </p>

            <div class="auth-beneficios">

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Registro gratuito
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Solicitudes desde cualquier dispositivo
                </div>

                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    Control de tus mandados
                </div>

            </div>

        </div>

        <div class="auth-formulario">

            <div class="auth-encabezado">

                <div class="card-icono">
                    <i class="bi bi-person-plus"></i>
                </div>

                <h2>Crea tu cuenta</h2>

                <p>Comienza tu experiencia con mandaBot.</p>

            </div>

            <form action="{{ route('registro.post') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label for="name" class="form-label">
                        Nombre completo
                    </label>

                    <div class="input-icono">

                        <i class="bi bi-person"></i>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control"
                               placeholder="Tu nombre completo"
                               value="{{ old('name') }}"
                               autocomplete="name"
                               required>

                    </div>

                    @error('name')
                        <span class="form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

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
                               required>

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
                               placeholder="Mínimo 8 caracteres"
                               autocomplete="new-password"
                               minlength="8"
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

                <div class="form-group">

                    <label for="password_confirmation"
                           class="form-label">

                        Confirmar contraseña

                    </label>

                    <div class="input-icono input-password">

                        <i class="bi bi-shield-lock"></i>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Repite tu contraseña"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="password-toggle"
                                data-password-toggle="password_confirmation"
                                aria-label="Mostrar contraseña">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <div class="form-group">

                    <label class="form-check">

                        <input type="checkbox"
                               name="politica_aceptada"
                               value="1"
                               @checked(old('politica_aceptada'))
                               required>

                        <span>
                            Acepto el tratamiento de mis datos
                            para el funcionamiento de este
                            prototipo académico.
                        </span>

                    </label>

                    @error('politica_aceptada')
                        <span class="form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block btn-lg">

                    Crear mi cuenta
                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <div class="auth-pie">

                ¿Ya tienes una cuenta?

                <a href="{{ route('login') }}">
                    Inicia sesión
                </a>

            </div>

        </div>

    </div>

</section>

@endsection