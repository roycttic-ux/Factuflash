# Guía de despliegue de FactuFlash

Esta guía describe lo configurado en el repositorio y los datos que faltan para publicar. Un flujo de GitHub no demuestra por sí mismo que el sistema esté en producción.

## Servicios de Docker

Desde la raíz del repositorio, Docker Compose coordina cuatro servicios:

| Servicio | Función |
|---|---|
| `mysql` | Base de datos MySQL 8; conserva sus datos en `db_data`. |
| `api` | Aplicación Laravel 12 ejecutada con PHP-FPM 8.2. |
| `scheduler` | Ejecuta las tareas programadas de Laravel cada minuto; comparte la imagen de la API. |
| `nginx` | Sirve la web compilada y deriva las solicitudes de API a PHP-FPM. |

La interfaz se compila al construir la imagen de Nginx. Los archivos subidos por Laravel persisten en el volumen `api_storage`. El servicio publica los puertos 80 y 443.

Para HTTPS, Nginx busca el certificado y la clave en:

- `/etc/letsencrypt/live/factuflash.com.ar/fullchain.pem`
- `/etc/letsencrypt/live/factuflash.com.ar/privkey.pem`

Docker monta `/etc/letsencrypt` desde el servidor, en modo de solo lectura. Antes de iniciar el sistema, el servidor debe tener certificados vigentes para ese dominio. Los certificados no se guardan en GitHub ni se incluyen en los paquetes.

## Variables privadas del servidor

Docker Compose necesita un archivo `.env` en `/home/ubuntu/sistemafacturacion/`. Debe incluir, entre otras variables, `MYSQL_ROOT_PASSWORD`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` y `APP_KEY`.

No guardes contraseñas, claves ni certificados en el repositorio. La publicación conserva el archivo `.env` existente en el servidor y excluye los archivos privados del paquete.

## Publicar desde Windows

El script `deploy_vps.ps1` prepara un paquete, comprueba que no incluya archivos privados, lo transfiere por SSH y ejecuta `deploy_release.sh` en el servidor. Para validar solamente el paquete, usa `-ValidateOnly`. Para publicar, define `VPS_HOST` y asegúrate de que OpenSSH pueda usar la clave configurada en tu PC.

El script se conecta como `ubuntu` y utiliza la carpeta `/home/ubuntu/sistemafacturacion/`. Ejecuta la publicación en segundo plano; revisa el registro remoto hasta encontrar `DEPLOY_OK`. No se confirmó una publicación correcta desde esta sesión.

## Publicar desde GitHub Actions

El flujo `.github/workflows/deploy.yml` usa el mismo paquete, carpeta del servidor y script de publicación que el procedimiento desde Windows. Para habilitarlo, agrega estos secretos en **Settings → Secrets and variables → Actions**:

- `VPS_HOST`: nombre o dirección del servidor.
- `VPS_SSH_KEY`: contenido de la clave privada autorizada para entrar como `ubuntu`.
- `VPS_SSH_FINGERPRINT`: huella SHA-256 de la clave pública SSH del servidor.
- `VPS_SSH_PASSPHRASE`: solo si la clave privada está protegida con contraseña.

El flujo revisa que estén definidos el servidor, la clave y la huella antes de transferir archivos. La huella se usa para comprobar la identidad del servidor. La clave privada y su contraseña no deben agregarse al repositorio.

Las ejecuciones anteriores usaban una configuración distinta, con la contraseña `VPS_PASSWORD` y la carpeta `/var/www/factuflash`. Fallaron antes de instalar dependencias porque GitHub no recibió una credencial SSH válida. El flujo actual queda preparado para usar la misma publicación por Docker que el script de Windows; falta agregar los secretos y validar una ejecución.

## Condiciones previas del servidor

El script remoto actual está preparado para actualizar una instalación Docker existente. Antes de ejecutarlo, el servidor debe tener:

- Docker Compose funcionando con los contenedores de FactuFlash ya creados.
- El archivo `.env` con los valores privados de Laravel y MySQL.
- Certificados TLS vigentes en `/etc/letsencrypt/live/factuflash.com.ar/`.
- Acceso SSH para el usuario `ubuntu`.

La ruta y el acceso SSH se pueden probar sin publicar claves en GitHub. Si el servidor todavía no tiene la primera instalación de Docker, hace falta preparar esa instalación antes de activar este flujo de actualizaciones.

## Datos que hay que respaldar

- MySQL conserva sus datos en el volumen `db_data`.
- Laravel guarda fotos y logos en `api_storage`.
- El script de actualización guarda una copia de la base, los archivos de configuración y las imágenes Docker anteriores en `~/factuflash-backups/`.

El repositorio no contiene una copia de los datos del servidor. Para recuperar el sistema se necesitan tanto la base MySQL como los archivos almacenados por Laravel.

## Comprobación de la publicación

El script remoto compila las imágenes, valida Nginx, ejecuta las migraciones y comprueba respuestas de la API y de la web. La publicación se considera terminada solo si el registro muestra `DEPLOY_OK`. Un envío exitoso del paquete no alcanza para confirmar que la web quedó disponible.
