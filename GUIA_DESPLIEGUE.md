# Guía de despliegue de FactuFlash

Esta guía describe lo que está configurado en el repositorio. Un archivo de despliegue no demuestra por sí solo que el sistema esté publicado o funcionando en un servidor.

## Servicios de Docker

Desde la raíz del repositorio, Docker Compose coordina cuatro servicios:

| Servicio | Función |
|---|---|
| `mysql` | Base de datos MySQL 8; conserva sus datos en `db_data`. |
| `api` | Aplicación Laravel 12 ejecutada con PHP-FPM 8.2. |
| `scheduler` | Ejecuta las tareas programadas de Laravel cada minuto; usa la misma imagen que la API. |
| `nginx` | Sirve la web compilada y deriva las solicitudes de API a PHP-FPM. |

La interfaz se compila dentro de la construcción de Nginx. Los archivos subidos por Laravel persisten en el volumen `api_storage`. La configuración publica el servicio web por el puerto 80. No incluye certificados para terminar TLS dentro del contenedor; si se necesita HTTPS, debe configurarse un certificado válido en la infraestructura que recibe el tráfico.

## Arranque local con Docker

Docker Compose necesita un archivo `.env` en la raíz con, al menos, las variables que consume `docker-compose.yml`: `MYSQL_ROOT_PASSWORD`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. La API también necesita las variables de Laravel, incluida una clave `APP_KEY`.

Con esa configuración preparada:

```powershell
docker compose up -d --build
docker compose ps
```

El primer comando construye y levanta los cuatro servicios. El segundo permite ver si están en ejecución. La web queda disponible en el puerto 80 de la máquina. No se anotan aquí contraseñas ni valores de producción.

## Publicación desde una PC con Windows

El script `deploy_vps.ps1` arma un paquete de publicación y excluye archivos de entorno, dependencias locales, archivos privados, bases SQLite y almacenamiento de la aplicación. Antes de subirlo, comprueba que el paquete no contenga archivos de entorno, claves, certificados ni almacenamiento.

Para revisar solo el paquete, el script admite `-ValidateOnly`. Para iniciar una publicación requiere definir `VPS_HOST` y tener acceso SSH como `ubuntu` mediante una clave disponible para OpenSSH. Usa `scp` y `ssh` en modo no interactivo; no solicita la contraseña por pantalla. El servidor debe tener preparada la carpeta `/home/ubuntu/sistemafacturacion/` y la configuración privada necesaria.

El script inicia el despliegue en segundo plano y devuelve la ubicación de un registro remoto. La publicación solo debe darse por terminada al revisar ese registro y encontrar la confirmación `DEPLOY_OK`. Esta sesión no comprobó una publicación exitosa con ese script.

## Flujo de GitHub Actions

También existe `.github/workflows/deploy.yml`. Es un flujo distinto: intenta copiar el repositorio a `/var/www/factuflash` y luego instala dependencias, migra la base y compila el frontend. Usa los secretos `VPS_HOST` y `VPS_PASSWORD`.

En las últimas ejecuciones revisadas, la transferencia falló porque GitHub Actions no pudo autenticarse con el servidor; por eso el paso de instalación y compilación no llegó a ejecutarse. El flujo de GitHub Actions y el script `deploy_vps.ps1` usan rutas y métodos de conexión diferentes. No se debe asumir que uno reemplaza al otro ni que alguno haya publicado una versión correctamente.

## Archivos persistentes

- MySQL conserva sus datos en el volumen `db_data`.
- Laravel guarda las imágenes y los logos en `api_storage`.
- Para respaldar el sistema hay que considerar ambos volúmenes. El repositorio no contiene una copia de los datos de producción.

## Verificaciones pendientes

- Configurar y probar el acceso al servidor sin publicar claves o contraseñas en GitHub.
- Elegir un único procedimiento de publicación y comprobarlo de principio a fin.
- Confirmar el HTTPS en el servidor o proxy que reciba el tráfico.
- Revisar el resultado del proceso y la disponibilidad real de la web y la API.

