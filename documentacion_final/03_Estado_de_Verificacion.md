# Estado de verificación de FactuFlash

**Revisión realizada:** 4 de diciembre de 2026  
**Repositorio web:** https://github.com/roycttic-ux/Factuflash  
**Repositorio Android:** https://github.com/roycttic-ux/FactuFlashMovil  
**Alcance:** código web y Android, repositorios, entregables institucionales recibidos y registros de GitHub disponibles en esta revisión.

## Confirmado en el repositorio web

- La interfaz está hecha con Vue 3, TypeScript y Vite.
- La API requiere Laravel 12 y PHP 8.2.
- La configuración de MySQL usa el prefijo `fy_`.
- El flujo de fotos de producto guarda archivos en `api/storage/app/public/products/`.
- El flujo del logo de empresa guarda archivos en `api/storage/app/public/logos/`.
- Docker Compose declara cuatro servicios: MySQL, API, Nginx y tareas programadas. Los volúmenes persistentes se llaman `db_data` y `api_storage`.
- Nginx sirve la interfaz y recibe las solicitudes dirigidas a la API.
- La documentación enlaza diagramas editables en Lucid. Los modelos ER y de clases se describen como conceptuales.
- La documentación web y móvil está redactada en español y describe ambos repositorios por separado.
- `npm run build` terminó correctamente en el proyecto local con TypeScript/Vite.
- `php artisan test` terminó con 108 pruebas aprobadas y 430 aserciones. Estas pruebas automatizadas no sustituyen los recorridos manuales de aceptación.

## Confirmado en el repositorio Android

- El cliente es una aplicación nativa Java y está en un repositorio independiente del web.
- El código incluye pantallas de acceso y consulta del panel, productos, clientes y facturas mediante la API REST. El registro deriva al formulario web. La interfaz móvil no se ha probado visualmente desde el cambio de Turnstile.
- Android no emite, edita ni elimina facturas en el código revisado.
- La app no permite tomar, seleccionar, guardar ni subir fotos de productos. El logo es un recurso gráfico incluido en el APK.
- El cambio de acceso con Turnstile y el envío de `captcha_token` se integró en `main` mediante el commit `941ab22`. El APK guardado en `releases/` sigue siendo anterior; el actualizado está disponible como artefacto de GitHub Actions.
- La [ejecución 22 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559) completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`. La prueba unitaria comprobó el campo `captcha_token`.
- Una prueba de integración separada envió a Laravel el pedido de acceso con el token oficial de prueba de Turnstile y una base SQLite temporal; consultó sesión, panel, productos, clientes y facturas, y comprobó el cierre de sesión. No ejecutó la interfaz Android. En la página del run está el [APK actualizado y los informes](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559).
- El APK es de depuración, requiere Android 7.0 o superior e Internet, y no está firmado con clave de distribución. No es una versión de tienda.
- El cambio ya integrado en `main` no se probó visualmente en un teléfono. El repositorio conserva una salida sin datos de dispositivo ni APK que informa tres pruebas instrumentadas aprobadas, pero no cubre el acceso actual con Turnstile. Otros intentos posteriores de GitHub Actions fallaron antes de ejecutar las pruebas de interfaz. La ejecución 22 comprobó compilación y API, no la interfaz Android. El APK actualizado no está instalado en un dispositivo.

## Despliegue

La portada de `https://factuflash.com.ar` respondió HTTP 200 el 4 de diciembre de 2026 y mostró el título “FactuFlash · Tu negocio, en orden”. Esa comprobación confirma que carga la página pública; no prueba el inicio de sesión, las operaciones internas ni la emisión fiscal. La configuración de Android contiene una dirección de API; eso por sí solo no demuestra que el servicio esté disponible. El último flujo de GitHub Actions, para el commit `bc7f34e`, falló durante la subida SCP. El registro informa que la acción no recibió una clave SSH privada ni una contraseña, por lo que no copió archivos y omitió la instalación y compilación remotas. Para reintentar el despliegue, revisar `VPS_HOST` y configurar `VPS_PASSWORD` en los secretos de Actions; no incluir sus valores en documentación. No se afirma que el sistema funcione en producción.

## Historia de GitHub

El repositorio web nuevo muestra dos ejecuciones de Actions con fallas; esas ejecuciones no son commits. El historial visible en GitHub corresponde a los commits efectivamente subidos a cada repositorio. El repositorio Android se publicó aparte y no mezcla archivos ni historial con el web. No se reconstruyeron como hechos los commits que no pudieron recuperarse del usuario anterior.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** se leyó la lista institucional local y se armó una matriz punto por punto. La matriz identifica documentos disponibles, verificaciones realizadas y pendientes; todavía hace falta la revisión del tutor.
- **Instalación Android:** descargar el APK del run 22, instalarlo en teléfono o emulador y registrar una prueba visual del WebView Turnstile y del acceso.
- **Cuenta de evaluación:** probar el recorrido de acceso y consultas con cuentas temporales por rol; no publicar credenciales privadas.
- **Prueba integral:** recorrer en una misma instalación web y Android las operaciones que se vayan a mostrar en la defensa.
- **ARCA:** probar la emisión real solo si se cuenta con credenciales, certificados y punto de venta autorizados; hasta entonces, se describe como pendiente de validación.
- **Flujos web:** probar inicio de sesión y operaciones con una cuenta temporal; la portada pública ya respondió HTTP 200.
- **Documento final:** el borrador integral de 15 páginas incluye los anexos preparados y se revisó visualmente. Faltan completar pruebas con resultados observados, ajustar cualquier requisito específico que indique la institución y recibir revisión/aprobación del tutor.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
