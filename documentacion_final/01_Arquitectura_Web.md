# Documentación técnica de FactuFlash

**Autor:** Ulises Roig  
**Correo institucional:** ulises.roig@davinci.edu.ar  
**Repositorio web:** https://github.com/roycttic-ux/Factuflash  
**Repositorio Android:** https://github.com/roycttic-ux/FactuFlashMovil  
**Alcance:** aplicación web y aplicación Android, descritas por separado.

## Cómo se organizan los dos proyectos

FactuFlash tiene una aplicación web y una aplicación Android en repositorios distintos. El código web y su API están en `roycttic-ux/Factuflash`; el cliente Android está en `roycttic-ux/FactuFlashMovil`. La app móvil consume la API web por Internet; no contiene una copia del backend.

## Web y API

El navegador muestra la interfaz Vue y envía solicitudes a la API. Laravel valida cada operación, aplica las reglas del sistema y lee o escribe los datos en MySQL.

Tecnologías verificadas en el código:

- **Interfaz:** Vue 3, TypeScript, Vite y Axios.
- **API:** Laravel 12 y PHP 8.2.
- **Autenticación:** Laravel Sanctum.
- **Base de datos:** MySQL 8 en Docker.
- **Servidor web:** Nginx.

El prefijo de las tablas MySQL está configurado como `fy_` en `api/config/database.php`. La estructura vigente se define en las migraciones de `api/database/migrations`. El archivo `base_de_datos.sql` es anterior y no contiene todas las migraciones que están hoy en el proyecto; para preparar esta versión hay que ejecutar las migraciones vigentes.

Las rutas principales están en `api/routes/api.php`: inicio de sesión, productos, clientes, facturas, reportes, configuración, caja, ARCA y dispositivos de cobro. Las operaciones privadas requieren autenticación.

## Aplicación Android

La app es nativa y está desarrollada en Java. Permite iniciar sesión y consultar el panel, los productos, los clientes y las facturas de una cuenta existente a través de la API REST. El registro de usuarios deriva al formulario web. En el código revisado, Android no emite, edita ni elimina facturas.

La app no permite tomar, seleccionar, subir ni guardar fotos de productos. El logo ubicado en `app/src/main/res/drawable/logo.png` es un recurso gráfico empaquetado dentro de la aplicación. No es una foto subida por el usuario ni se almacena en una carpeta de imágenes del teléfono.

El APK actual y los informes se descargan del artefacto `apk-y-pruebas-factuflash-movil` en la [ejecución 24 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406), disponible hasta el 3 de enero de 2027. Esa ejecución compiló la app, pasó pruebas unitarias y revisión estática, verificó la API con datos ficticios y ejecutó una prueba instrumentada de pantallas en emulador Android. No es una prueba en teléfono físico ni usa el servidor productivo. El APK es una compilación debug, no está firmado para distribución.

El cliente móvil usa por defecto `https://factuflash.com.ar/api/v1/`. La existencia de esa URL en la configuración de la app no demuestra que la API esté disponible ni que el sistema esté desplegado correctamente.

## Dónde se guardan las imágenes web

Las imágenes son archivos guardados por Laravel. MySQL conserva sus rutas, no el contenido de cada imagen.

- **Logo de la empresa:** `POST /api/v1/settings/logo` guarda el archivo en `logos/`.
- **Imagen principal de un producto:** el controlador de productos la guarda en `products/`.
- **Imágenes adicionales:** también quedan en `products/`.

En una instalación local, las carpetas son:

- `api/storage/app/public/logos/`
- `api/storage/app/public/products/`

En Docker, el volumen `api_storage` conserva los archivos en `/var/www/html/storage`. Nginx monta ese volumen en modo lectura y los sirve por las rutas `/api/storage/` y `/storage/`. Por ejemplo, la base guarda una ruta como `products/...` para ubicar el archivo correspondiente.

La aplicación Android revisada no sube fotos; por eso, no hay un flujo móvil de fotos que describir para esta versión.

## Qué ejecuta Docker Compose

El archivo `docker-compose.yml` coordina cuatro servicios:

- **mysql:** MySQL 8, con datos persistidos en `db_data`.
- **api:** Laravel con PHP-FPM, que comparte `api_storage`.
- **scheduler:** ejecuta las tareas programadas y usa la imagen de la API.
- **nginx:** sirve la interfaz compilada, recibe el tráfico web y deriva las solicitudes de API.

La interfaz se compila con Node 20 y Nginx sirve los archivos resultantes. Compose publica los puertos 80 y 443. Para HTTPS, Nginx requiere certificados vigentes en `/etc/letsencrypt/live/factuflash.com.ar/`; Docker monta la carpeta del servidor en modo lectura. No hay claves ni certificados dentro del repositorio.

Las credenciales y claves de producción pertenecen a la configuración privada del servidor. Para respaldar los datos se deben conservar tanto el volumen de MySQL como el almacenamiento de Laravel.

## Cuentas de prueba

El seeder de Laravel crea un usuario de desarrollo usando `DatabaseSeeder.php` y `UserFactory.php`. La cuenta sirve para una base local y no debe utilizarse en producción. El README público explica que el seeder crea una cuenta local de demostración. Sus credenciales de desarrollo no sirven para producción y no se publican juntas en este repositorio.

También existe `api/seed_test_user.php`, que apunta a una base diferente de la configuración registrada en `base_de_datos.sql`. No se debe ejecutar sin revisar antes la conexión y el entorno.

## Para explicarlo en la defensa

- La interfaz web y la API se comunican mediante solicitudes HTTP; Laravel valida y procesa cada operación.
- Los datos de clientes, productos y facturas se almacenan en MySQL.
- Las fotos web son archivos. La base de datos conserva sus rutas.
- Android es otro cliente: consulta información mediante la API, pero no emite ni modifica facturas en la versión revisada.
- El logo de Android está incluido en el APK; la app no guarda fotos de usuario.
- Nginx sirve la web y deriva las solicitudes de API a Laravel/PHP-FPM.
- Hay que respaldar tanto la base de datos como los archivos subidos.
- La ejecución 24 completó una prueba instrumentada de interfaz en emulador. Queda pendiente instalarla en un teléfono físico si la evaluación requiere esa evidencia.

Esta guía describe los repositorios y el código revisados. No confirma que el servidor público esté disponible ni que la emisión ante ARCA esté habilitada en producción.
