# mandaBot (ManDaDiBot)

Sistema web de mandados y filas atendidos por robots virtuales. Proyecto semestral de **Ingeniería de Software I** (man-4100553-1-2026-03), Universidad Nacional de Colombia, sede Manizales.

Un cliente se registra, solicita un mandado (tipo, descripción, origen y destino), el sistema le asigna automáticamente un robot disponible y el mandado avanza por sus estados. El cliente recibe notificaciones en cada cambio y puede consultar el historial; el operador supervisa las solicitudes activas.

**Equipo:** Miguel Andrés Betancur Valencia · Simón Alberto Casadiego Chacón · Miguel Rivera

**Jira:** proyecto **ManDaDiBot** (clave `SCRUM`) · sprint *Sprint 1 – Incremento funcional*

---

## Tecnologías

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.3 · Laravel 12 |
| Base de datos | SQLite (archivo `database/database.sqlite`) |
| Frontend | Blade · CSS propio (`public/css/mandabot.css`) · Bootstrap Icons |
| Pruebas | PHPUnit (`php artisan test`) |

## Requisitos

- **PHP 8.2 o superior** con las extensiones `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3` y `zip`.
- **Composer** 2.x.
- Git.

Comprobar: `php -v` y `php -m`.

> **Windows con Laragon/XAMPP:** si `php -v` muestra 8.1 o menos, descarga PHP 8.3 (*VS16 x64 Thread Safe*) de windows.php.net, descomprímelo en `C:\laragon\bin\php\`, crea `php.ini` a partir de `php.ini-development` y activa las extensiones de arriba (quitar el `;` de `extension_dir = "ext"` y de cada `extension=`).

## Instalación

```bash
git clone https://github.com/MiguelBetancur/proyecto_software.git
cd proyecto_software

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite        # en CMD de Windows: type nul > database\database.sqlite
php artisan migrate --seed
```

## Ejecutar

```bash
php artisan serve
```

Abrir **http://127.0.0.1:8000**.

### Usuarios de prueba

Todos con la contraseña **`Mandabot123*`**:

| Rol | Correo |
|-----|--------|
| Cliente | `cliente@mandabot.com` |
| Operador | `operador@mandabot.com` |
| Administrador | `admin@mandabot.com` |
| Establecimiento aliado | `aliado@mandabot.com` |

Los seeders también crean el catálogo (tipos de mandado, ubicaciones, establecimientos) y 5 robots (`MB-001` a `MB-005`).

Para volver a dejar la base de datos limpia: `php artisan migrate:fresh --seed`.

## Pruebas automatizadas

```bash
php artisan test
```

Las pruebas usan una base de datos en memoria, así que no tocan los datos locales.

| Archivo | Qué verifica |
|---------|--------------|
| `tests/Feature/EstadoMandadoServiceTest.php` | Transiciones válidas e inválidas, historial y notificaciones (SCRUM-29) |
| `tests/Feature/AsignacionRobotServiceTest.php` | Asignación automática de robot, espera sin robots, liberación (SCRUM-26) |
| `tests/Feature/NotificacionesHistorialTest.php` | Centro de notificaciones y vista de historial, permisos (SCRUM-30, SCRUM-29) |
| `tests/Feature/MandadoTest.php` | Validaciones, confirmación, "Mis mandados", detalle y cancelación (SCRUM-21 a 24) |
| `tests/Feature/PersistenciaTest.php` | 20 solicitudes se conservan sin referencias huérfanas (SCRUM-50) |

### Verificación manual de persistencia (SCRUM-50)

```bash
php artisan mandabot:persistencia crear       # crea 20 solicitudes y guarda una "foto"
# detener el servidor o reiniciar el equipo
php artisan mandabot:persistencia verificar   # compara con la foto y busca referencias huérfanas
```

## Estructura principal

```
app/
├── Http/Controllers/
│   ├── AuthController.php              registro, inicio y cierre de sesión
│   ├── DashboardController.php         panel según el rol
│   ├── MandadoController.php           solicitar, listar, ver y cancelar mandados
│   ├── NotificacionController.php      centro de notificaciones
│   └── HistorialEstadoController.php   historial de estados de un mandado
├── Services/
│   ├── EstadoMandadoService.php        ÚNICO punto para cambiar el estado de un mandado
│   └── AsignacionRobotService.php      asignación y liberación de robots
├── Models/                             User, Mandado, Robot, Simulacion, HistorialEstado, Notificacion, …
└── Console/Commands/VerificarPersistencia.php
database/migrations · database/seeders
resources/views/                        vistas Blade (layouts/panel, notificaciones, mandados, …)
routes/web.php
```

### Estados de un mandado

```
SOLICITADO → ASIGNADO → EN_CAMINO → EN_EJECUCION → COMPLETADO
     │            │          │            │
     └─ CANCELADO ┘          └── RECHAZADO (desde cualquier estado activo)
```

Todo cambio de estado pasa por `EstadoMandadoService::cambiarEstado()`, que valida la transición, guarda el historial (quién y por qué) y notifica al cliente. Al llegar a un estado final, el robot se libera y se asigna a la solicitud en espera más antigua.

## Forma de trabajo

- Rama principal: `main`. Cada integrante trabaja en su rama (`betancur`, `simon`, `rivera`) y entrega con Pull Request.
- Los mensajes de commit empiezan con la clave de Jira, por ejemplo `SCRUM-26: asignacion automatica de robot`.
- Antes de empezar: `git checkout main && git pull`, luego `git checkout <rama> && git merge main`.
