# Guía de despliegue de FactuFlash

Esta guía describe lo que está configurado en el repositorio. Que exista un procedimiento de publicación no demuestra que el sistema esté funcionando en un servidor.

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

Docker monta el directorio del servidor `/etc/letsencrypt` como solo lectura. Por eso, antes de iniciar Compose en el servidor deben estar instalados ahí certificados vigentes para el dominio. Los certificados no están en el repositorio ni se copian con el paquete de publicación.

## Variables necesarias

Docker Compose necesita un archivo `.env` en la raíz con las variables que consume `docker-compose.yml`: `MYSQL_ROOT_PASSWORD`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. La API también necesita las variables de Laravel, incluida una clave `APP_KEY`.

No guardes claves, contraseñas ni certificados en GitHub. El script de publicación excluye los archivos de entorno y los certificados; el servidor debe conservar su propia configuración privada.

## Arranque en el servidor

Una vez preparado el archivo `.env` y verificada la instalación de certificados del dominio:

```bash
docker compose up -d --build
docker compose ps
```

El primer comando construye y levanta los cuatro servicios. El segundo muestra su estado. La aplicación queda disponible en el dominio cuando el DNS, el certificado y el servidor están configurados. Esta sesión no comprobó un arranque real en el VPS.

## Publicación desde una PC con Windows

El script `deploy_vps.ps1` arma un paquete y excluye archivos de entorno, dependencias locales, bases SQLite y archivos de almacenamiento. Antes de subirlo, comprueba que no incluya archivos privados, claves, certificados ni almacenamiento.

Para revisar solo el paquete, el script admite `-ValidateOnly`. Para publicar requiere definir `VPS_HOST` y tener acceso SSH como `ubuntu` mediante una clave disponible para OpenSSH. Usa `scp` y `ssh` en modo no interactivo; no solicita la contraseña por pantalla. El servidor debe tener preparada la carpeta `/home/ubuntu/sistemafacturacion/`, las variables privadas y los certificados de HTTPS.

El script inicia el despliegue en segundo plano y devuelve la ubicación de un registro remoto. La publicación solo debe darse por terminada al revisar ese registro y encontrar la confirmación `DEPLOY_OK`. No se confirmó una ejecución correcta con este script.

## Flujo de GitHub Actions

También existe `.github/workflows/deploy.yml`. Es otro procedimiento: intenta copiar el repositorio a `/var/www/factuflash` y luego instala dependencias, migra la base y compila la interfaz. Usa los secretos `VPS_HOST` y `VPS_PASSWORD`.

En las últimas ejecuciones revisadas, la transferencia falló porque GitHub Actions no pudo autenticarse con el servidor; los pasos de instalación y compilación no llegaron a ejecutarse. Este flujo y el script `deploy_vps.ps1` usan rutas y métodos de conexión diferentes. No se debe asumir que uno reemplaza al otro ni que alguno haya publicado una versión correctamente.

## Datos que hay que respaldar

- MySQL conserva sus datos en el volumen `db_data`.
- Laravel guarda las imágenes y los logos en `api_storage`.
- Para respaldar el sistema hay que considerar ambos volúmenes. El repositorio no contiene una copia de los datos del servidor.

## Pendiente para dar por terminado el despliegue

- Configurar el acceso al servidor sin publicar claves o contraseñas en GitHub.
- Confirmar que el servidor conserva las variables privadas y los certificados TLS del dominio.
- Elegir un procedimiento de publicación y comprobarlo de principio a fin.
- Revisar el registro del proceso y comprobar que la web y la API respondan.
