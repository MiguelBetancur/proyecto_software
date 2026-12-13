document.addEventListener('DOMContentLoaded', function () {

    // Menu responsive

    const menuToggle = document.getElementById('menuToggle');
    const menuNavegacion = document.getElementById('menuNavegacion');

    if (menuToggle && menuNavegacion) {

        menuToggle.addEventListener('click', function () {

            const abierto = menuNavegacion.classList.toggle('activo');

            menuToggle.setAttribute('aria-expanded', abierto);

            const icono = menuToggle.querySelector('i');

            if (icono) {
                icono.classList.toggle('bi-list', !abierto);
                icono.classList.toggle('bi-x-lg', abierto);
            }

        });

    }

    // Mostrar y ocultar contraseñas

    document.querySelectorAll('[data-password-toggle]')
        .forEach(function (boton) {

            boton.addEventListener('click', function () {

                const input = document.getElementById(
                    boton.dataset.passwordToggle
                );

                if (!input) return;

                const mostrar = input.type === 'password';

                input.type = mostrar ? 'text' : 'password';

                boton.setAttribute(
                    'aria-label',
                    mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
                );

                const icono = boton.querySelector('i');

                if (icono) {
                    icono.classList.toggle('bi-eye', !mostrar);
                    icono.classList.toggle('bi-eye-slash', mostrar);
                }

            });

        });

});