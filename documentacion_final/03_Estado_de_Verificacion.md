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
- Docker Compose declara MySQL, API, Nginx y un servicio de tareas programadas; los volúmenes persistentes se llaman `db_data` y `api_storage`.
- Los diagramas enlazados en el índice están en Lucid. El modelo ER y el de clases se describen como conceptuales.
- Los README de la raíz, API y frontend, la propuesta técnica y la guía de despliegue se actualizaron en español según la configuración actual. Vite usa un proxy local de `/api` hacia `http://localhost:8000`.

## Despliegue web

En las ejecuciones de GitHub Actions n.º 7 a 12 revisadas el 4 de diciembre de 2026, el paso **“Subir archivos al servidor”** terminó con error. El registro de la ejecución n.º 12 informa: `can't connect without a private SSH key or password`. El paso siguiente, que instala dependencias y compila, quedó omitido. GitHub Actions no recibió una clave privada ni una contraseña para la conexión SCP.

Después de esas ejecuciones, el workflow se ajustó para ignorar cambios de Markdown, de `documentacion_final/`, de `.gitignore` y del propio workflow. Esos cambios documentales ya no intentan desplegar la aplicación. Los cambios de código siguen activando el despliegue y requieren configurar la autenticación del servidor.

La API de GitHub no muestra despliegues registrados para este repositorio. Eso no permite descartar un servidor configurado fuera de GitHub, pero no hay evidencia de producción verificable desde el repo.

Por eso, el código está en GitHub, pero esta ejecución no demuestra que el sistema esté desplegado ni que la aplicación web funcione en producción. Hace falta configurar correctamente la autenticación SSH del servidor en el entorno de GitHub y volver a validar el despliegue. No se deben escribir esas claves en el repositorio.

## Repositorio histórico con nombre parecido

También aparece públicamente `IIulixesII/Tp_Facturacion`. Su README describe otro sistema PHP de facturación de luz, con módulos de clientes, caja, soporte y turnos. No es el repo Android y no se debe mezclar con FactuFlash sin que la consigna lo pida explícitamente.

## Pendiente de comprobar para cerrar la entrega

- **Documento LaTeX:** `04_PDF_FINAL_BORRADOR/main.tex` compiló correctamente en el editor de Codex el 4 de diciembre de 2026. Eso confirma la compilación de la fuente, pero falta exportar y revisar visualmente el PDF definitivo.

- **Consigna oficial:** leer el PDF “Lista de entregables” y comparar cada punto con el contenido final. El archivo local no pudo abrirse desde esta sesión y la búsqueda pública por su nombre no encontró una copia.
- **Proyecto Android:** el código móvil no aparece entre los repositorios accesibles en la cuenta conectada. Falta confirmar su URL o poder leer la carpeta local.
- **APK:** no hay evidencia en esta revisión de compilación o instalación exitosa del APK.
- **Fotos en Android:** falta inspeccionar el código para diferenciar archivos temporales del teléfono de imágenes ya enviadas al servidor.
- **Cuentas de evaluación:** hay que probar una cuenta en una instalación local. No se publica una contraseña de demostración en el README.
- **Documentación consolidada en la PC:** no se pudo verificar la carpeta local completa ni reunir sus documentos originales desde esta sesión.

No se marca ningún punto pendiente como cumplido hasta tener una comprobación directa.
