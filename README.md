# FactuFlash

Proyecto final de Analista de Sistemas para gestionar productos, clientes, facturas y stock. Este repositorio contiene la aplicación web y su API. La aplicación Android se desarrolla y versiona por separado.

## Componentes

- **Web:** Vue 3, TypeScript y Vite, dentro de `frontend/`.
- **API:** Laravel 12, PHP 8.2 y Sanctum, dentro de `api/`.
- **Datos:** MySQL 8 en Docker; el entorno de desarrollo también puede configurarse con SQLite.
- **Servidor web:** Nginx y PHP-FPM en la configuración Docker.
- **Android:** aplicación nativa Java en [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil). El código móvil no está incluido en este repositorio.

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

Laravel queda disponible en `http://localhost:8000`. `php artisan migrate --seed` crea una cuenta de demostración local con rol de dueño. La configuración de desarrollo usa las claves de prueba de Turnstile para que el acceso se pueda probar en `localhost`. La contraseña y las claves de prueba son solo para desarrollo; no uses esa configuración en producción.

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

### Validación automática

La [ejecución 3 de GitHub Actions](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323) pasó las 108 pruebas de la API (430 aserciones), compiló la interfaz web y ejecutó las migraciones y el seeder de demostración local.

### Docker

La raíz del repositorio incluye `docker-compose.yml`, `Dockerfile.nginx` y la configuración de la API. Esa configuración prepara Nginx, PHP-FPM, MySQL y los volúmenes persistentes. La existencia de esos archivos no demuestra por sí sola que el despliegue en un servidor esté activo.

## Imágenes y documentos

Laravel guarda logos en `api/storage/app/public/logos/` e imágenes de productos en `api/storage/app/public/products/`. En Docker, el almacenamiento se conserva en el volumen `api_storage`; la base de datos usa el volumen `db_data`.

La aplicación Android no permite tomar, elegir ni subir fotos de productos. El logo de la app está incluido como recurso gráfico dentro del APK y no es una foto de usuario.

## Aplicación móvil

El [APK de evaluación publicado en main](https://raw.githubusercontent.com/roycttic-ux/FactuFlashMovil/main/releases/FactuFlash-Movil-debug-es-2026-12-04.apk) es una compilación de depuración para Android 7.0 o superior. Requiere Internet y una cuenta habilitada en el servidor. SHA-256: `1bd8beb11c5eed1b1dd2120bf2b332028c8e6feaf420e3f837a152d215f71663`. Es anterior al cambio de compatibilidad con Turnstile.

El cambio móvil que agrega el token de Turnstile al acceso ya está integrado en `main` (commit `941ab22`). [El CI compiló la app, ejecutó pruebas unitarias y lint y comprobó el login y las rutas de la API con una base temporal](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559). La prueba del WebView en un teléfono y el acceso con una cuenta real siguen pendientes.

## Alcance y estado

La emisión real de comprobantes ante ARCA permanece pendiente de validación con credenciales y punto de venta autorizados. El estado del despliegue y los pendientes se detallan en [documentacion_final](./documentacion_final/).

Desarrollado por Ulises Roig · Analista de Sistemas · Escuela Da Vinci
