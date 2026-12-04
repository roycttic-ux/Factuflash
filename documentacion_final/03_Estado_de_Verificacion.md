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
- El programador de tareas comparte la imagen de la API. Docker Compose ahora declara ese nombre explícitamente.
- Nginx publica HTTP por el puerto 80. No se encontró en el repositorio un certificado TLS que permita afirmar que HTTPS termina dentro del contenedor.
- Los diagramas enlazados en el índice están en Lucid. El modelo ER y el de clases se describen como conceptuales.
- Los README de la raíz, API y frontend, la propuesta técnica y las guías están redactados en español y describen el repositorio web. El proyecto Android se documenta por separado cuando se pueda revisar su repositorio.

## Despliegue web

En las ejecuciones de GitHub Actions n.º 7 a 12 revisadas el 4 de diciembre de 2026, el paso **“Subir archivos al servidor”** terminó con error. El registro de la ejecución n.º 12 informa: `can't connect without a private SSH key or password`. El paso siguiente, que instala dependencias y compila, quedó omitido.

Después de esas ejecuciones, el workflow se ajustó para ignorar cambios de Markdown, de `documentacion_final/`, de `.gitignore` y del propio workflow. Los cambios documentales ya no intentan desplegar la aplicación. Los cambios de código todavía activan el flujo de GitHub Actions, que requiere acceso válido al servidor.

La API de GitHub no muestra despliegues registrados para este repositorio. Eso no permite descartar un servidor configurado fuera de GitHub, pero no hay evidencia de producción verificable desde el repo. El script manual `deploy_vps.ps1` también requiere validar el acceso SSH y revisar su registro remoto; no se confirmó una ejecución correcta.

Por eso, el código está en GitHub, pero esta revisión no demuestra que el sistema esté desplegado ni que funcione en producción.

## Repositorios separados

La cuenta nueva conectada muestra el repositorio web `roycttic-ux/Factuflash`. La aplicación Android debe quedar en otro repositorio. En esta revisión no se encontró una URL confirmada del repositorio móvil y no se incorporó código Android al repositorio web.

También aparece públicamente `IIulixesII/Tp_Facturacion`. Su README describe otro sistema PHP de facturación de luz, con módulos de clientes, caja, soporte y turnos. No es el repo Android de FactuFlash y no se debe mezclar.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** leer el PDF “Lista de entregables” y comparar cada punto con el contenido final. El archivo local no pudo abrirse desde esta sesión y la búsqueda pública por su nombre no encontró una copia.
- **Proyecto Android:** revisar el código desde su carpeta o repositorio separado y registrar la URL correcta.
- **APK:** no hay evidencia en esta revisión de compilación o instalación exitosa.
- **Fotos en Android:** inspeccionar el código móvil para identificar archivos temporales del teléfono y el envío al servidor.
- **Cuentas de evaluación:** probar una cuenta en una instalación local. No publicar la contraseña de demostración.
- **Despliegue:** validar el acceso al servidor, escoger un procedimiento y comprobar que la web y la API respondan.
- **Documento final:** la fuente `04_PDF_FINAL_BORRADOR/main.tex` compiló correctamente en el editor de Codex el 4 de diciembre de 2026. Falta exportar y revisar visualmente el PDF definitivo.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
