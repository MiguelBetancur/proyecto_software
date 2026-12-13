<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('titulo', 'Inicio') | mandaBot</title>

    <link rel="stylesheet"
          href="{{ asset('css/mandabot.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @stack('estilos')
</head>

<body>

    <header class="navbar">
        <div class="navbar-container">

            <a href="{{ route('inicio') }}" class="logo">
                <div class="logo-icono">
                    <i class="bi bi-robot"></i>
                </div>

                <span>manda<span class="logo-acento">Bot</span></span>
            </a>

            <button class="menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Abrir menú"
                    aria-controls="menuNavegacion"
                    aria-expanded="false">

                <i class="bi bi-list"></i>
            </button>

            <nav class="navbar-links" id="menuNavegacion">

                @guest

                    <a href="{{ route('inicio') }}">
                        Inicio
                    </a>

                    <a href="{{ route('login') }}">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('registro') }}"
                       class="btn btn-primary">
                        Crear cuenta
                    </a>

                @endguest

                @auth

                    <a href="{{ route('dashboard') }}">
                        <i class="bi bi-grid"></i>
                        Mi panel
                    </a>

                    <span class="usuario-nav">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline">

                            <i class="bi bi-box-arrow-right"></i>
                            Salir

                        </button>

                    </form>

                @endauth

            </nav>

        </div>
    </header>

    <main class="contenido-principal">

        @if(session('success'))
            <div class="alerta alerta-exito">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alerta alerta-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('contenido')

    </main>

    <footer class="footer">

        <div class="footer-container">

            <div>
                <a href="{{ route('inicio') }}" class="logo">
                    <i class="bi bi-robot"></i>
                    <span>manda<span class="logo-acento">Bot</span></span>
                </a>

                <p>Tu tiempo importa. Nosotros hacemos el mandado.</p>
            </div>

            <div class="footer-info">
                <p>Proyecto de Ingeniería de Software</p>
                <p>Universidad Nacional de Colombia</p>
                <p>&copy; {{ date('Y') }} mandaBot</p>
            </div>

        </div>

    </footer>

    <script src="{{ asset('js/mandabot.js') }}"></script>

    @stack('scripts')

</body>
</html>