# API de FactuFlash

Este directorio contiene la API del sistema web. Está desarrollada con Laravel 12 y requiere PHP 8.2 o superior.

## Preparar una copia local

Desde este directorio:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

El entorno de ejemplo usa SQLite. Para usar MySQL, configura la conexión en `.env` antes de correr migraciones. La configuración MySQL del proyecto usa el prefijo de tablas `fy_`.

```powershell
php artisan migrate --seed
php artisan serve
```

La API se inicia en `http://localhost:8000`; las rutas están bajo `/api/v1`. Para desarrollar la interfaz también, inicia Vite desde `../frontend`; su proxy reenvía `/api` a este servidor.

## Cuenta administradora

La migración `2026_12_04_000001_promote_configured_admin.php` usa `FACTUFLASH_ADMIN_EMAIL`, sin incluir una dirección fija. Si una instalación necesita promover una cuenta, configura esa variable en el `.env` privado antes de migrar; la cuenta debe existir en la base. Si está vacía, la migración no cambia roles. La migración anterior se conserva para respetar el historial. No publiques el `.env` ni uses esta variable como sustituto de contraseñas seguras.

## Archivos

- Rutas: `routes/api.php`
- Migraciones: `database/migrations/`
- Seeder de desarrollo: `database/seeders/DatabaseSeeder.php`
- Modelos y controladores: `app/Models/` y `app/Http/Controllers/Api/V1/`
- Fotos públicas: `storage/app/public/logos/` y `storage/app/public/products/`

Los datos del usuario de prueba que crea el seeder son solo para una base local. No se deben usar en producción.

## Validación fiscal

La API incluye operaciones de configuración de ARCA y generación/carga de certificados. La emisión y consulta de comprobantes reales todavía requiere la validación externa descrita en `ARCA_VALIDACION_PENDIENTE.md`.

No guardes credenciales reales, claves privadas ni certificados en Git.
