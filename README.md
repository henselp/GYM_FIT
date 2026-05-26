# GYMFIT — MVC Architecture (PHP + PostgreSQL)

> ## 📦 RESUMEN DE LA MIGRACIÓN
>
> ### 🏗️ Arquitectura
> | De (monolítico) | A (MVC) |
> |---|---|
> | 7 archivos PHP sueltos (`php/*.php`) | 6 Controladores en `app/controllers/` |
> | SQL mezclado con lógica en cada PHP | 5 Modelos en `app/models/` (solo SQL) |
> | 7 HTML estáticos en raíz (`index.html`, etc.) | 11 Vistas PHP en `app/views/` con layouts |
> | `config.php` monolítico (DB+session+helpers+auth) | `config/database.php`, `config/app.php`, `config/helpers.php` |
> | Sin routing (acceso directo a archivos) | Front controller + `routes/web.php` (20+ rutas) |
> | Sin autoloader | `spl_autoload_register()` automático |
>
> ### 🔒 Seguridad
> | Problema | Solución |
> |---|---|
> | Session Fixation | `session_regenerate_id(true)` post-login |
> | Sin CSRF | Helpers `csrf_token()`, `csrf_field()`, `verify_csrf()` |
> | XSS en `innerHTML` | `escHtml()` JS + `esc()` PHP para todo output |
> | Exposición de errores | `logger()` con `error_log`, sin `$e->getMessage()` en JSON |
> | Cookies sin protección | `httponly=true`, `samesite=Lax` en `session_set_cookie_params()` |
> | Sin validación de email | `filter_var($email, FILTER_VALIDATE_EMAIL)` |
> | Auth sin contexto (API vs página) | URLs `/api/*` → JSON 401, páginas → redirect 302 a `/login` |
>
> ### 📊 Reportes nuevos (Chart.js)
> - **Usuarios por rol** → gráfico doughnut + tabla con %
> - **Rutinas por fecha** → gráfico de líneas (doble eje) + tabla (30 días)
> - **Registros mensuales** → gráfico de barras + tabla (6 meses)
> - **Top entrenadores** → tabla ranking por clientes
>
> ### 🗄️ Base de datos
> - Índices agregados en `creado_en`, `entrenador_id`, `asignada_en`
> - CHECK constraint en `edad > 0`
> - Datos históricos de rutinas para reportes
>
> ### 📁 Archivos originales
> Todo el código anterior se respaldó intacto en `_legacy/`:
> `_legacy/index.html`, `_legacy/login.html`, `_legacy/php/`, `_legacy/css/`, `_legacy/js/`, `_legacy/sql/`

Sitio web público + plataforma privada con dos roles (Entrenador / Cliente).
Arquitectura MVC clásica con PHP puro, PostgreSQL, Bootstrap 5 y JavaScript vanilla.

## 📁 Estructura MVC

```
gymfit/
│
├── app/                          # Código de la aplicación
│   ├── controllers/              # Controladores (lógica, validación, sesiones)
│   │   ├── AuthController.php    #   Login, registro, logout, sesión
│   │   ├── ClientController.php  #   CRUD de clientes por entrenador
│   │   ├── ContactController.php #   Formulario de contacto
│   │   ├── DashboardController.php # Paneles y landing page
│   │   ├── ReportController.php  #   Reportes estadísticos
│   │   └── RoutineController.php #   Asignación de rutinas
│   │
│   ├── models/                   # Modelos (Toda consulta SQL aquí)
│   │   ├── User.php              #   Usuarios: auth, registro, conteos
│   │   ├── Client.php            #   Relación entrenador-cliente
│   │   ├── Routine.php           #   Rutinas: CRUD, historial, estadísticas
│   │   ├── Contact.php           #   Mensajes de contacto
│   │   └── Report.php            #   Reportes: consultas agregadas
│   │
│   └── views/                    # Vistas (solo HTML/PHP, sin lógica)
│       ├── layouts/              # Layouts reutilizables
│       │   ├── header.php        #   <head>, CSS, apertura <body>
│       │   ├── footer.php        #   JS, cierre <body>
│       │   └── navbar.php        #   Barra de navegación pública
│       ├── auth/                 # Páginas de autenticación
│       │   ├── login.php
│       │   ├── registro.php
│       │   └── seleccionar-rol.php
│       ├── public/               # Landing page
│       │   └── index.php
│       ├── entrenador/           # Vistas del panel entrenador
│       │   ├── panel.php
│       │   ├── asignar-rutina.php
│       │   └── historial.php
│       ├── cliente/              # Vistas del panel cliente
│       │   └── panel.php
│       └── reportes/             # Reportes estadísticos
│           └── index.php
│
├── config/                       # Configuración
│   ├── app.php                   #   Config global, sesión, CSRF token
│   ├── database.php              #   Conexión PDO a PostgreSQL
│   └── helpers.php               #   Funciones auxiliares
│
├── public/                       # Document root (punto de entrada)
│   ├── index.php                 # Front controller
│   ├── assets/
│   │   ├── css/styles.css        #   Estilos Bootstrap + custom
│   │   ├── js/app.js             #   JS común (API, auth, toast)
│   │   └── img/
│   └── router.php                # Router para dev server
│
├── routes/
│   └── web.php                   # Definición de rutas
│
├── database/
│   └── schema.sql                # Esquema + datos demo
│
├── storage/
│   └── logs/
│       └── app.log               # Logs de la aplicación
│
├── router.php                    # Router para servidor embebido
└── README.md
```

## ⚙️ Instalación

### 1. Requisitos
- PHP 8.0+ con extensión `pdo_pgsql` habilitada
- PostgreSQL 13+ (administrado con **pgAdmin**)
- Servidor web (Apache, Nginx, o `php -S`)

### 2. Crear la base de datos
1. Abre **pgAdmin** y crea una base de datos llamada `gymfit`.
2. Abre el **Query Tool** sobre esa base de datos.
3. Carga y ejecuta el archivo `database/schema.sql`.

Esto crea las tablas y usuarios de prueba:

| Rol         | Email                   | Contraseña |
|-------------|-------------------------|------------|
| Entrenador  | entrenador@gymfit.com   | 123456     |
| Cliente     | juanperez@gmail.com     | 123456     |
| Cliente     | anagomez@gmail.com      | 123456     |

### 3. Configurar conexión
Edita `config/database.php` y ajusta:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '5432');
define('DB_NAME', 'gymfit');
define('DB_USER', 'postgres');
define('DB_PASS', 'tu_password');
```

### 4. Ejecutar
**Servidor embebido de PHP:**
```bash
php -S localhost:8000 router.php
```

Abre [http://localhost:8000](http://localhost:8000)

## 🧩 Endpoints API

| Ruta                          | Método | Descripción                          |
|-------------------------------|--------|--------------------------------------|
| `/api/login`                  | POST   | `{email, password, rol?}`            |
| `/api/registro`               | POST   | `{nombre, email, password, rol}`     |
| `/api/logout`                 | POST   | Cierra sesión                        |
| `/api/me`                     | GET    | Usuario actual                       |
| `/api/clientes`               | GET    | Lista de clientes del entrenador     |
| `/api/clientes`               | POST   | Asignar cliente por email            |
| `/api/rutinas`                | GET    | `?cliente_id=N` — última rutina      |
| `/api/rutinas`                | POST   | `{cliente_id, contenido, observaciones}` |
| `/api/contacto`               | POST   | Mensaje del formulario público       |
| `/api/reportes/usuarios-por-rol`  | GET | Datos para gráfico de usuarios     |
| `/api/reportes/rutinas-por-fecha` | GET | Datos para gráfico de rutinas      |

## 🧩 Rutas de páginas

| Ruta              | Descripción                          |
|-------------------|--------------------------------------|
| `/`               | Landing page pública                 |
| `/login`          | Inicio de sesión                     |
| `/registro`       | Registro de usuario                  |
| `/entrenador`     | Panel del entrenador                 |
| `/cliente`        | Panel del cliente                    |
| `/asignar-rutina` | Asignar rutina a cliente             |
| `/rutinas/historial` | Historial de rutinas asignadas    |
| `/reportes`       | Reportes estadísticos con gráficos   |

## 🔐 Seguridad implementada
- Contraseñas hasheadas con **bcrypt** (PostgreSQL pgcrypto)
- **PDO + prepared statements** (sin SQL injection)
- **session_regenerate_id()** después de login (anti session fixation)
- **CSRF token** en helpers (listo para forms)
- **Escaping HTML** con `esc()` y `escHtml()` JS
- Control de acceso por **rol** en cada controlador
- **Error logging** sin exposición de detalles internos
- **httponly + samesite** en cookies de sesión
- **JSON_HEX_*** flags en `json_encode` para prevenir XSS

## 📊 Reportes incluidos
1. **Usuarios por rol** — Tabla + gráfico doughnut
2. **Rutinas por fecha** — Tabla + gráfico de líneas (30 días)
3. **Registros mensuales** — Tabla + gráfico de barras
4. **Top entrenadores** — Ranking por cantidad de clientes

## 🎨 Personalización
Toda la paleta de colores está en `public/assets/css/styles.css` bajo `:root`.

- Rojo: `#e63946`
- Fondo: `#0e0e0e`
- Fuente: Inter
