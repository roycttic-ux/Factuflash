# Estado de verificación de FactuFlash

**Revisión realizada:** 4 de diciembre de 2026  
**Repositorio revisado:** https://github.com/roycttic-ux/Factuflash  
**Alcance:** código web y registros de GitHub disponibles en esta revisión.

## Confirmado en el repositorio web

- La interfaz está hecha con Vue 3, TypeScript y Vite.
- La API requiere Laravel 12 y PHP 8.2.
- La configuración de MySQL usa el prefijo `fy_`.
- El flujo de fotos de producto guarda archivos en `api/storage/app/public/products/`.
- El flujo del logo de empresa guarda archivos en `api/storage/app/public/logos/`.
- Docker Compose declara cuatro servicios: MySQL, API, Nginx y tareas programadas. Los volúmenes persistentes se llaman `db_data` y `api_storage`.
- El servicio de tareas comparte la imagen de la API. Compose declara explícitamente el nombre de esa imagen.
- Nginx publica los puertos 80 y 443. Para HTTPS espera certificados vigentes en `/etc/letsencrypt/live/factuflash.com.ar/`, montados desde el servidor. Los certificados no se incluyen en el repositorio ni en el paquete de publicación.
- Los diagramas enlazados en el índice están en Lucid. El modelo ER y el de clases se describen como conceptuales.
- Los README de la raíz, API y frontend, la propuesta técnica y las guías están redactados en español y describen el repositorio web. La documentación de Android debe permanecer en su propio repositorio.

## Despliegue web

Las ejecuciones de GitHub Actions n.º 7 a 12 y n.º 14 a 16 revisadas el 4 de diciembre de 2026 usaban una versión anterior del flujo, que intentaba transferir el proyecto a `/var/www/factuflash` con la contraseña `VPS_PASSWORD`. Las ejecuciones n.º 12 y n.º 16 informaron: `can't connect without a private SSH key or password`. No llegaron a instalar dependencias ni a compilar la interfaz.

El flujo actual se modificó para usar el mismo paquete y el mismo script remoto que `deploy_vps.ps1`. Ahora requiere que se configuren en GitHub los secretos `VPS_HOST`, `VPS_SSH_KEY` y `VPS_SSH_FINGERPRINT`; la clave debe tener acceso SSH para `ubuntu`. Si la clave tiene contraseña, también se configura `VPS_SSH_PASSPHRASE`.

El procedimiento remoto actual actualiza una instalación Docker que ya exista; no hace la instalación inicial. También requiere el archivo privado `.env` y certificados vigentes en el servidor. La nueva configuración aún no tuvo una ejecución exitosa, porque depende de esos datos externos.

La API de GitHub no muestra despliegues registrados para este repositorio. Eso no descarta un servidor configurado fuera de GitHub, pero no hay evidencia de producción verificable aquí. Por eso, el código está en GitHub, pero esta revisión no confirma que el sistema esté desplegado ni que funcione en producción.

## Repositorios separados

La cuenta nueva conectada muestra el repositorio web `roycttic-ux/Factuflash`. La aplicación Android debe mantenerse en otro repositorio. No se encontró una URL confirmada del repositorio móvil y no se incorporó código Android al repositorio web.

También aparece públicamente `IIulixesII/Tp_Facturacion`. Su README describe otro sistema PHP de facturación de luz, con módulos de clientes, caja, soporte y turnos. No es el repositorio Android de FactuFlash y no se debe mezclar.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** leer el PDF “Lista de entregables” y comparar cada punto con el contenido final. El archivo local no pudo abrirse desde esta sesión y la búsqueda pública por su nombre no encontró una copia.
- **Proyecto Android:** revisar el código desde su carpeta o repositorio separado y registrar la URL correcta.
- **APK:** no hay evidencia en esta revisión de compilación o instalación exitosa.
- **Fotos en Android:** inspeccionar el código móvil para identificar los archivos temporales del teléfono y el envío al servidor.
- **Cuentas de evaluación:** probar una cuenta en una instalación local. No publicar la contraseña de demostración.
- **Despliegue:** configurar los secretos, comprobar que el servidor cumple los requisitos previos y revisar el registro hasta `DEPLOY_OK`.
- **Documento final:** la fuente `04_PDF_FINAL_BORRADOR/main.tex` compiló correctamente en el editor de Codex el 4 de diciembre de 2026. Falta exportar y revisar visualmente el PDF definitivo.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
