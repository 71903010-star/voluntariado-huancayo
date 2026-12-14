# Red Voluntaria Huancayo

Aplicación web que conecta a **voluntarios** con **organizaciones sociales** de la provincia de Huancayo (Junín).
Proyecto del curso de Programación Web, desarrollado con **Laravel 13** (arquitectura MVC).

## Funcionalidades

| Rol | Puede |
|---|---|
| Visitante | Ver actividades, filtrar por causa y distrito, registrarse |
| Voluntario | Postular, retirarse, ver su historial de horas e imprimir su constancia |
| Organización (ONG) | Registrar sus datos, publicar/editar/eliminar actividades, aceptar o rechazar postulantes y registrar asistencia |
| Administrador | Verificar organizaciones, gestionar categorías, activar/desactivar usuarios y ver indicadores de impacto |

## Requisitos

- PHP 8.3 o superior (con extensiones `pdo_sqlite` o `pdo_mysql`, `mbstring`, `openssl`)
- Composer 2
- SQLite (por defecto) o MySQL/MariaDB (por ejemplo con XAMPP o Laragon)

## Instalación

```bash
composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
```

**Opción A – SQLite (más rápida):**
```bash
# Linux/Mac
touch database/database.sqlite
# Windows (PowerShell)
New-Item database/database.sqlite
```

**Opción B – MySQL:** crea la base `red_voluntaria` y en `.env` cambia:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=red_voluntaria
DB_USERNAME=root
DB_PASSWORD=
```

Luego:
```bash
php artisan migrate --seed
php artisan serve
```
Abre http://localhost:8000

## Usuarios de demostración

Contraseña de todos: `Clave2026`

| Correo | Rol |
|---|---|
| admin@redvoluntaria.pe | Administrador |
| comedor@redvoluntaria.pe | ONG verificada |
| verde@redvoluntaria.pe | ONG verificada |
| albergue@redvoluntaria.pe | ONG pendiente de verificación |
| ana@correo.pe | Voluntaria (con horas y constancia) |

## Pruebas automáticas

```bash
php artisan test
```

## Estructura principal

```
app/
  Http/Controllers/      Controladores (Auth, Voluntario, Ong, Admin)
  Http/Middleware/       VerificarRol, CuentaActiva, CabecerasSeguridad
  Http/Requests/         Validación de formularios
  Models/                User, Organizacion, Actividad, Postulacion, Categoria
  Policies/              ActividadPolicy (cada ONG solo gestiona lo suyo)
config/huancayo.php      Distritos de la provincia
database/migrations/     Tablas
database/seeders/        Datos de demostración
resources/views/         Vistas Blade (Bootstrap 5)
routes/web.php           Rutas agrupadas por rol
tests/Feature/           Pruebas de seguridad y reglas de negocio
```

## Seguridad aplicada

- Contraseñas cifradas con bcrypt.
- Protección CSRF en todos los formularios.
- Validación del lado del servidor (Form Requests).
- Autorización por rol (middleware) y por propietario (Policies) para evitar IDOR.
- Límite de 5 intentos de inicio de sesión por minuto.
- Regeneración de la sesión al iniciar y al cerrar sesión.
- Escape automático de HTML en Blade (XSS) y consultas preparadas de Eloquent (inyección SQL).
- Protección contra asignación masiva (`$fillable`; el rol y la verificación no se pueden enviar desde formularios).
- Cabeceras HTTP de seguridad (X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy).

## Licencias de terceros

Ver [LICENCIAS.md](LICENCIAS.md).
