# FactuFlash

Proyecto final de Analista de Sistemas para gestionar productos, clientes, facturas y stock. Este repositorio contiene la aplicación web y su API. La aplicación Android se desarrolla y versiona por separado en [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil).

## Componentes

- **Web:** Vue 3, TypeScript y Vite, dentro de `frontend/`.
- **API:** Laravel 12, PHP 8.2 y Sanctum, dentro de `api/`.
- **Datos:** MySQL 8 en Docker; el entorno de desarrollo también puede configurarse con SQLite.
- **Servidor web:** Nginx y PHP-FPM en la configuración Docker.
- **Android:** aplicación nativa Java en un repositorio independiente. Su código no está incluido aquí.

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

El archivo `.env.example` viene configurado con SQLite. Si vas a usar MySQL, cambia `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` antes de migrar. Para crear cuentas ficticias locales, agrega `FACTUFLASH_DEMO_PASSWORD` con una clave elegida por vos; no subas `.env` a Git.

```powershell
php artisan migrate --seed
php artisan serve
```

Laravel queda disponible en `http://localhost:8000`. En `APP_ENV=local`, el seeder prepara perfiles de titular, administrador, cajero y usuario general; en `testing` usa la clave de desarrollo `password`. Fuera de esos entornos no crea cuentas. La configuración de desarrollo usa claves de prueba de Turnstile para permitir el acceso en `localhost`. Consultá la [guía de cuentas locales](documentacion_final/05_Cuentas_Prueba_Locales.md); no uses esas cuentas ni claves en producción.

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

## Validación automática

La [ejecución 9 de GitHub Actions](https://github.com/roycttic-ux/Factuflash/actions/runs/47390652872) pasó las 109 pruebas de la API (432 aserciones), compiló la interfaz web y verificó el seeder local para los cuatro perfiles de prueba. La clave del seeder se entrega solo en el entorno de CI; no se publica ni crea cuentas en el sitio productivo.

La [ejecución 24 del repositorio Android](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) compiló la aplicación móvil, probó el contrato de la API con una base ficticia y ejecutó un recorrido instrumentado en emulador. La app Android está en otro repositorio y no comparte el historial Git de este proyecto.

## Docker

La raíz del repositorio incluye `docker-compose.yml`, `Dockerfile.nginx` y la configuración de la API. Esa configuración prepara Nginx, PHP-FPM, MySQL y los volúmenes persistentes. La existencia de esos archivos no demuestra por sí sola que el despliegue en un servidor esté activo.

## Imágenes y documentos

Laravel guarda logos en `api/storage/app/public/logos/` e imágenes de productos en `api/storage/app/public/products/`. En Docker, el almacenamiento se conserva en el volumen `api_storage`; la base de datos usa el volumen `db_data`.

La aplicación Android no permite tomar, elegir ni subir fotos de productos. El logo de la app está incluido como recurso gráfico dentro del APK.

## Aplicación móvil

El APK de evaluación actualizado se descarga del artefacto `apk-y-pruebas-factuflash-movil` en la [ejecución 24 de Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406), disponible hasta el 3 de enero de 2027. Es una compilación de depuración y no está firmada para distribución. La prueba automatizada usa una API local, base temporal y claves ficticias de Turnstile; no representa una validación del servidor productivo.

El archivo en `releases/` es anterior al cambio de Turnstile y no corresponde a la versión actual.

## Alcance y estado

La emisión real de comprobantes ante ARCA permanece pendiente de validación con credenciales, certificados y punto de venta autorizados. El [PDF del proyecto](./documentacion_final/FactuFlash_Proyecto_Final.pdf), el cronograma y el estado de verificación están en [documentacion_final](./documentacion_final/).

Desarrollado por Ulises Roig · Analista de Sistemas · Escuela Da Vinci
