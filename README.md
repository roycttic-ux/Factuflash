# FactuFlash

Proyecto final de Analista de Sistemas para gestionar productos, clientes, facturas y stock. El repositorio contiene la aplicación web y su API. La aplicación Android se mantiene en otro proyecto y no está incluida aquí.

## Componentes

- **Web:** Vue 3, TypeScript y Vite, dentro de `frontend/`.
- **API:** Laravel 12, PHP 8.2 y Sanctum, dentro de `api/`.
- **Datos:** MySQL 8 en Docker; el entorno de desarrollo también puede configurarse con SQLite.
- **Servidor web:** Nginx y PHP-FPM en la configuración Docker.

El precio de los productos admite costo en USD y ajustes por porcentaje. No se presenta como actualización automática de una cotización externa sin comprobar ese recorrido en la versión que se exponga.

## Ejecución local

Se necesitan PHP 8.2 o superior, Composer y Node.js 20.19.x en la rama 20, o 22.12 o superior. Abrí una terminal para cada proceso.

### 1. API

Desde la raíz del repositorio:

```powershell
cd api
composer install
Copy-Item .env.example .env
php artisan key:generate
```

El archivo `.env.example` viene configurado con SQLite. Si vas a usar MySQL, cambia `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` antes de migrar.

```powershell
php artisan migrate --seed
php artisan serve
```

Laravel queda disponible en `http://localhost:8000`. El seeder crea un usuario local para desarrollo. Sus datos se definen en `api/database/seeders/DatabaseSeeder.php` y `api/database/factories/UserFactory.php`; usa esa cuenta solo en una base local.

### 2. Web

En otra terminal, desde la raíz:

```powershell
cd frontend
npm ci
npm run dev
```

Abrí `http://localhost:5173`. Vite reenvía las solicitudes `/api` a `http://localhost:8000`, según `frontend/vite.config.ts`; no se configura `VITE_API_URL`.

Para generar los archivos web de producción:

```powershell
npm run build
```

### Docker

La raíz del repositorio incluye `docker-compose.yml`, `Dockerfile.nginx` y la configuración de la API. Esa configuración prepara Nginx, PHP-FPM, MySQL y los volúmenes persistentes. La existencia de esos archivos no demuestra por sí sola que el despliegue en un servidor esté activo.

## Imágenes y documentos

Laravel guarda logos en `api/storage/app/public/logos/` e imágenes de productos en `api/storage/app/public/products/`. En Docker, el almacenamiento se conserva en el volumen `api_storage`; la base de datos usa el volumen `db_data`.

## Alcance y estado

La emisión real de comprobantes ante ARCA permanece pendiente de validación con credenciales y punto de venta autorizados. El estado del despliegue y los pendientes se detallan en [documentacion_final](./documentacion_final/).

El repositorio Android es independiente; su URL y su documentación deben agregarse cuando se confirme cuál es el repo correcto.

---
Desarrollado por Ulises Roig Bonavitta · Analista de Sistemas · Escuela Da Vinci
