# Guía de despliegue de FactuFlash

Esta guía describe lo configurado en el repositorio y los datos que faltan para publicar. Que exista un flujo de GitHub no demuestra que el sistema esté en producción.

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

Docker monta `/etc/letsencrypt` desde el servidor, en modo de solo lectura. Antes de iniciar Compose, el servidor debe tener certificados vigentes para ese dominio. Los certificados no se guardan en GitHub ni se incluyen en los paquetes.

## Variables privadas del servidor

Docker Compose necesita un archivo `.env` en `/home/ubuntu/sistemafacturacion/`. Debe incluir, entre otras variables, `MYSQL_ROOT_PASSWORD`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` y `APP_KEY`.

No guardes contraseñas, claves ni certificados en el repositorio. El script `deploy_vps.ps1` excluye archivos privados del paquete y conserva el `.env` que ya esté en el servidor.

## Publicar desde Windows

El script `deploy_vps.ps1` prepara un paquete, comprueba que no incluya archivos privados, lo transfiere por SSH y ejecuta `deploy_release.sh` en el servidor. Para validar solamente el paquete, usa `-ValidateOnly`. Para publicar, define `VPS_HOST` y asegúrate de que OpenSSH pueda usar la clave configurada en tu PC.

El script se conecta como `ubuntu` y utiliza la carpeta `/home/ubuntu/sistemafacturacion/`. Ejecuta la publicación en segundo plano; revisa el registro remoto hasta encontrar `DEPLOY_OK`. No se confirmó una publicación correcta desde esta sesión.

## Publicación automática de GitHub Actions

El flujo actual de `.github/workflows/deploy.yml` es distinto del script de Windows: copia el repositorio a `/var/www/factuflash` y después instala dependencias, ejecuta migraciones y compila la interfaz. Usa `VPS_HOST` y acepta `VPS_PASSWORD` o una clave privada mediante `VPS_SSH_KEY`; si la clave está protegida, admite `VPS_SSH_PASSPHRASE`. El usuario remoto sigue siendo `ubuntu`. Una validación previa detiene el flujo e indica qué dato de conexión falta, sin mostrar secretos. No llama a `deploy_release.sh` ni publica con Docker Compose.

La ejecución [run 32](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698311) falló durante la transferencia SCP porque GitHub Actions no recibió una clave SSH ni una contraseña. El paso de instalación no llegó a ejecutarse. El flujo ahora acepta contraseña o clave privada y valida que haya datos de conexión antes de transferir. Aún no confirma una publicación: falta configurar los secretos en Settings → Secrets and variables → Actions y repetir la ejecución. Este flujo tampoco está unificado con el procedimiento de Docker usado por el script local.

Para habilitar este flujo, en el repositorio abrí **Settings → Secrets and variables → Actions → New repository secret** y cargá `VPS_HOST` con la dirección del servidor y una de estas opciones: `VPS_PASSWORD` con la contraseña SSH del usuario `ubuntu`, o `VPS_SSH_KEY` con el contenido completo de una clave privada autorizada en el servidor. Si la clave tiene frase de paso, agregá `VPS_SSH_PASSPHRASE`. No guardes la clave en Git ni la pegues en el chat. Después, para volver a probarlo sin otro cambio de código, abrí **Actions → Despliegue de FactuFlash → Run workflow** y elegí la rama `main`. También se ejecuta automáticamente con un push de código que no esté incluido en `paths-ignore`; los cambios solo en documentación o en `.github/` no disparan el despliegue.

Cambiar ese flujo para que ejecute el despliegue Docker tendría efectos en el servidor cada vez que se publique código: construiría imágenes y ejecutaría migraciones. Antes de activarlo hay que confirmar los datos de conexión y que el servidor ya tenga la instalación, variables y certificados necesarios.

## Datos que hay que respaldar

- MySQL conserva sus datos en el volumen `db_data`.
- Laravel guarda fotos y logos en `api_storage`.
- El script de actualización guarda una copia de la base, los archivos de configuración y las imágenes Docker anteriores en `~/factuflash-backups/`.

Si una actualización falla después de ejecutar migraciones, el script vuelve a colocar la configuración y las imágenes anteriores, pero **no restaura la base automáticamente**. El archivo `database.sql.gz` queda como respaldo para una recuperación manual; antes de restaurarlo hay que evaluar los cambios posteriores para no perder datos.

El repositorio no contiene una copia de los datos del servidor. Para recuperar el sistema se necesitan tanto la base MySQL como los archivos almacenados por Laravel.

## Comprobación de la publicación

El script remoto compila las imágenes, valida Nginx, ejecuta las migraciones y comprueba respuestas de la API y la web. Solo se considera terminada una publicación cuando el registro muestra `DEPLOY_OK`. Un envío exitoso de archivos no alcanza para confirmar que la aplicación quedó disponible.
