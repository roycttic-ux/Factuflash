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
- Los README de la raíz, API y frontend, la propuesta técnica y las guías están redactados en español y describen el repositorio web. La documentación del proyecto Android debe estar en su repositorio separado.

## Despliegue web

En las ejecuciones de GitHub Actions n.º 7 a 12 y n.º 14 a 16 revisadas el 4 de diciembre de 2026, el paso **“Subir archivos al servidor”** terminó con error. Los registros de las ejecuciones n.º 12 y n.º 16 indican: `can't connect without a private SSH key or password`. En la ejecución n.º 16, la instalación y compilación quedaron omitidas.

El flujo de GitHub Actions se ajustó para ignorar cambios de Markdown, de `documentacion_final/`, de `.gitignore` y del propio flujo. Los cambios documentales ya no intentan desplegar la aplicación. Los cambios de código siguen activando la publicación automática y requieren autenticación válida.

La API de GitHub no muestra despliegues registrados para este repositorio. Eso no descarta un servidor configurado fuera de GitHub, pero aquí no hay evidencia de producción verificable. El script manual `deploy_vps.ps1` también requiere validar el acceso SSH, contar con las variables y certificados del servidor, y revisar el registro remoto. No se confirmó una ejecución correcta.

Por eso, el código está en GitHub, pero esta revisión no demuestra que el sistema esté desplegado ni que funcione en producción.

## Repositorios separados

La cuenta nueva conectada muestra el repositorio web `roycttic-ux/Factuflash`. La aplicación Android debe mantenerse en otro repositorio. En esta revisión no se encontró una URL confirmada del repositorio móvil y no se incorporó código Android al repositorio web.

También aparece públicamente `IIulixesII/Tp_Facturacion`. Su README describe otro sistema PHP de facturación de luz, con módulos de clientes, caja, soporte y turnos. No es el repositorio Android de FactuFlash y no se debe mezclar.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** leer el PDF “Lista de entregables” y comparar cada punto con el contenido final. El archivo local no pudo abrirse desde esta sesión y la búsqueda pública por su nombre no encontró una copia.
- **Proyecto Android:** revisar el código desde su carpeta o repositorio separado y registrar la URL correcta.
- **APK:** no hay evidencia en esta revisión de compilación o instalación exitosa.
- **Fotos en Android:** inspeccionar el código móvil para identificar los archivos temporales del teléfono y el envío al servidor.
- **Cuentas de evaluación:** probar una cuenta en una instalación local. No publicar la contraseña de demostración.
- **Despliegue:** validar el acceso al servidor, confirmar sus certificados, escoger un procedimiento y comprobar que la web y la API respondan.
- **Documento final:** la fuente `04_PDF_FINAL_BORRADOR/main.tex` compiló correctamente en el editor de Codex el 4 de diciembre de 2026. Falta exportar y revisar visualmente el PDF definitivo.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
