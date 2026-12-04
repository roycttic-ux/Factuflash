# Documentación técnica de FactuFlash Web

**Autor:** Ulises Roig  
**Repositorio web:** https://github.com/roycttic-ux/Factuflash  
**Alcance:** aplicación web y servicios de este repositorio. Android se documenta en su propio repositorio.

## Web y móvil son proyectos separados

FactuFlash tiene una aplicación web y una aplicación Android, con repositorios distintos. En esta revisión pude consultar el repositorio web. No tengo confirmada la URL del repositorio Android, así que sus rutas, funciones, fotos locales y resultado del APK quedan pendientes de revisar. No agregué código móvil a este repositorio.

## Cómo se organiza la versión web

El navegador muestra la interfaz Vue y envía solicitudes a la API. Laravel valida cada operación, aplica las reglas del sistema y lee o escribe los datos en MySQL.

Tecnologías verificadas en el código:

- **Interfaz:** Vue 3, TypeScript, Vite y Axios.
- **API:** Laravel 12 y PHP 8.2.
- **Autenticación:** Laravel Sanctum.
- **Base de datos:** MySQL 8 en Docker.
- **Servidor web:** Nginx.

El prefijo de las tablas MySQL está configurado como `fy_` en `api/config/database.php`. La estructura vigente se define en las migraciones de `api/database/migrations`. El archivo `base_de_datos.sql` es anterior y no contiene todas las migraciones que están hoy en el proyecto; para preparar esta versión hay que ejecutar las migraciones vigentes.

Las rutas principales están en `api/routes/api.php`: inicio de sesión, productos, clientes, facturas, reportes, configuración, caja, ARCA y dispositivos de cobro. Las operaciones privadas requieren autenticación.

## Dónde se guardan las imágenes web

Las imágenes son archivos guardados por Laravel. MySQL conserva sus rutas, no el contenido de cada imagen.

- **Logo de la empresa:** `POST /api/v1/settings/logo` guarda el archivo en `logos/`.
- **Imagen principal de un producto:** el controlador de productos la guarda en `products/`.
- **Imágenes adicionales:** también quedan en `products/`.

En una instalación local, las carpetas son:

- `api/storage/app/public/logos/`
- `api/storage/app/public/products/`

En Docker, el volumen `api_storage` conserva los archivos en `/var/www/html/storage`. Nginx monta ese volumen en modo lectura y los sirve por las rutas `/api/storage/` y `/storage/`. Por ejemplo, la base guarda una ruta como `products/...` para ubicar el archivo correspondiente.

Una foto seleccionada desde Android no llega al servidor hasta que la app la envía a la API. Para explicar dónde se conserva antes de ese envío hay que revisar el código móvil.

## Qué ejecuta Docker Compose

El archivo `docker-compose.yml` coordina cuatro servicios:

- **mysql:** MySQL 8, con datos persistidos en `db_data`.
- **api:** Laravel con PHP-FPM, que comparte `api_storage`.
- **scheduler:** ejecuta las tareas programadas y usa la imagen de la API.
- **nginx:** sirve la interfaz compilada, recibe el tráfico web y deriva las solicitudes de API.

La interfaz se compila con Node 20 y Nginx sirve los archivos resultantes. Compose publica los puertos 80 y 443. Para HTTPS, Nginx requiere certificados vigentes en `/etc/letsencrypt/live/factuflash.com.ar/`; Docker monta la carpeta del servidor en modo lectura. No hay claves ni certificados dentro del repositorio.

Las credenciales y claves de producción pertenecen a la configuración privada del servidor. Para respaldar los datos se deben conservar tanto el volumen de MySQL como el almacenamiento de Laravel.

## Cuentas de prueba

El seeder de Laravel crea un usuario de desarrollo usando `DatabaseSeeder.php` y `UserFactory.php`. La cuenta sirve para una base local y no debe utilizarse en producción. El README público indica dónde se define, sin publicar la contraseña.

También existe `api/seed_test_user.php`, que apunta a una base diferente de la configuración registrada en `base_de_datos.sql`. No se debe ejecutar sin revisar antes la conexión y el entorno.

## Para explicarlo en la defensa

- La interfaz y la API se comunican por solicitudes HTTP; Laravel valida y procesa cada operación.
- Los datos de clientes, productos y facturas se almacenan en MySQL.
- Las fotos y los logos se guardan como archivos. La base de datos conserva sus rutas.
- Nginx sirve la web y deriva las solicitudes de API a Laravel/PHP-FPM.
- Hay que respaldar la base y los archivos subidos.
- La web y Android tienen repositorios separados. La explicación de Android se completa al revisar su código y su APK.

Esta guía describe lo que pude comprobar en el repositorio web. No reemplaza la lista oficial de entregables ni confirma funciones del móvil o un despliegue en producción.
