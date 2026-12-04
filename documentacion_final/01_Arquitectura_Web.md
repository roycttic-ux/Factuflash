# FactuFlash — documentación técnica del sistema web

**Autor:** Ulises Roig  
**Repositorio web:** https://github.com/roycttic-ux/Factuflash  
**Alcance:** aplicación web y servicios del repositorio. La documentación de Android va en su repositorio separado.

## Separación entre web y móvil

FactuFlash tiene dos proyectos: este repositorio web y un proyecto Android independiente. El repositorio conectado y revisado aquí es el web. Las rutas internas, las fotos temporales del teléfono, las funciones disponibles y el APK se deben describir desde el código del repositorio Android; no se completan por suposición.

## Arquitectura web

El navegador carga la interfaz Vue, que consulta la API. Laravel valida cada operación, aplica las reglas del negocio y lee o escribe en MySQL.

Tecnologías verificadas en el código:

- **Interfaz:** Vue 3, TypeScript, Vite y Axios.
- **API:** Laravel 12 y PHP 8.2.
- **Autenticación:** Laravel Sanctum.
- **Base de datos:** MySQL 8 en Docker.
- **Servidor de entrada:** Nginx.

El prefijo de tablas MySQL configurado en `api/config/database.php` es `fy_`. Las migraciones de `api/database/migrations` describen la estructura vigente. `base_de_datos.sql` es una exportación anterior: registra migraciones hasta junio de 2026 y no incluye todas las migraciones posteriores que hoy están en el repositorio. Para preparar la versión actual, hay que ejecutar las migraciones vigentes.

Las rutas principales se declaran en `api/routes/api.php`: autenticación, productos, clientes, facturas, reportes, configuración, caja, ARCA y dispositivos de cobro. Las operaciones privadas requieren autenticación.

## Dónde se guardan las imágenes web

Las imágenes se guardan como archivos en el disco público de Laravel. La base de datos conserva la ruta, no el contenido de la imagen.

- **Logo de la empresa:** `POST /api/v1/settings/logo` guarda en `logos/`.
- **Imagen principal de producto:** `ProductController` la guarda en `products/`.
- **Imágenes adicionales de producto:** también se guardan en `products/`.

En una instalación local, las carpetas son:

- `api/storage/app/public/logos/`
- `api/storage/app/public/products/`

En Docker, el volumen `api_storage` monta el almacenamiento en `/var/www/html/storage`; Nginx lo monta en modo lectura. La configuración publica los archivos por `/api/storage/` y también reconoce `/storage/`. Las rutas de los registros son relativas, por ejemplo `logos/...` o `products/...`.

Una foto escogida en Android no llega al servidor hasta que la app la envía a la API. El almacenamiento temporal del teléfono se debe confirmar revisando el código Android.

## Infraestructura incluida

`docker-compose.yml` define:

- **mysql:** MySQL 8; persiste datos en el volumen `db_data`.
- **api:** Laravel en PHP-FPM; usa el volumen `api_storage`.
- **scheduler:** ejecuta las tareas programadas de Laravel.
- **nginx:** sirve la interfaz compilada y deriva las solicitudes de API.

La imagen de API parte de `php:8.2-fpm-alpine`. La interfaz se compila con Node 20 y se copia a la imagen final de Nginx. Docker publica los puertos 80 y 443. Las claves y credenciales de producción van en variables privadas, nunca en la documentación.

## Cuenta de demostración

El README del repositorio describe una cuenta de muestra. El volcado SQL contiene el registro y un hash de contraseña, pero eso no confirma que la contraseña publicada siga funcionando. Hay que probar el acceso en una instalación local antes de la defensa.

También existe `api/seed_test_user.php`, configurado para una base distinta de la que declara `base_de_datos.sql`. No debe ejecutarse sin revisar antes la conexión y el entorno; no es un mecanismo para crear cuentas de producción.

## Para explicar en la defensa

- Los datos estructurados se guardan en MySQL; las imágenes, como archivos.
- Vue se comunica con la API autenticada.
- Nginx es el punto de entrada; PHP-FPM ejecuta Laravel.
- Hay que respaldar tanto la base MySQL como el volumen de archivos.
- Web y Android se entregan en repositorios distintos. La documentación móvil completará la URL del repo, funciones reales, llamadas a la API, guardado temporal de fotos y resultado de compilación del APK.

## Diferencias en los textos antiguos

El README principal dice Laravel 10 y la guía de despliegue menciona Laravel 11. El código vigente requiere Laravel 12 en `api/composer.json` y PHP 8.2 en `api/Dockerfile`. Para versión y dependencias prevalecen esos archivos de configuración; conviene corregir los textos viejos al integrar toda la entrega.

Esta ficha cubre únicamente lo comprobado en el repositorio web. No sustituye la lista oficial de entregables ni afirma que el APK haya sido compilado o probado.
