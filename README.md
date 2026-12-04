# FutPlay

Plataforma web de gestión de torneos de fútbol en Bogotá (Laravel + MySQL/MariaDB + Vite).

## Instalación

1. Importar `database/sql/base_futplay.sql` en phpMyAdmin (crea y llena `base_futplay`).
2. Revisar `.env` (`DB_DATABASE=base_futplay`, `DB_USERNAME`, `DB_PASSWORD`).
3. En la carpeta del proyecto:

```
composer install
npm install
npm run build
php artisan optimize:clear
php artisan serve
```

Para desarrollo: `npm run dev` en una segunda terminal.

## Estructura

- `resources/css/{componentes,auth,paginas,dashboards}`: todo el CSS por módulo.
- `resources/js/{componentes,auth,paginas,dashboards}`: scripts por módulo.
- `resources/views/{layouts,partials,dashboards}`: vistas Blade.
- `app/Http/Controllers`: un controlador por rol.
- `config/limites.php`: premio, sueldos, fechas, cupos y bloqueo de login.
- `database/sql/base_futplay.sql`: base de datos completa.

## Reglas principales

- Premio del torneo: entre $2.000.000 y $10.000.000.
- Sueldo árbitro: $1.800.000 a $4.200.000. Sueldo entrenador: $1.200.000 a $4.200.000.
- Fechas de torneo y partidos: 2026-01-01 a 2027-12-31.
- Documento y teléfono: solo dígitos, mínimo 10.
- Registro como administrador: exige el código `CODIGO_ADMIN` definido en `.env` (cámbialo antes de entregar). Si está vacío, nadie puede registrarse como administrador.
- Login: 3 intentos fallidos bloquean el acceso 15 minutos (tabla `intento_login`).

## API REST

Base: `/api`. Respuestas en JSON. Autenticación con token `Authorization: Bearer <token>`.

- `POST /api/login` devuelve el token.
- `GET /api/torneos`, `GET /api/torneos/{id}`, `GET /api/localidades`, `GET /api/categorias`, `GET /api/posiciones`: públicos.
- `POST /api/torneos` (organizador), `PUT|PATCH /api/torneos/{id}` y `DELETE /api/torneos/{id}` (organizador dueño o administrador).
- `GET /api/mis-torneos`, `GET /api/yo`, `POST /api/logout`, `GET /api/reportes/resumen` (administrador).

Códigos: 200, 201, 204, 401, 403, 404, 409, 422, 423.

## Reportes

Panel del administrador, sección Reportes: reporte general imprimible (PDF desde el navegador) y CSV de usuarios, torneos, inscripciones y sueldos.

## Componente móvil

`/movil`: aplicación web móvil instalable (manifest y service worker) que consume la API.
