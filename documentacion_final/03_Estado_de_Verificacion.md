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
- La [ejecución 3 de GitHub Actions para web y API](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323) pasó las 108 pruebas de Laravel (430 aserciones), compiló la interfaz Vue para producción y ejecutó las migraciones y el seeder de demostración local. Estas comprobaciones no sustituyen los recorridos manuales de aceptación.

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

La portada de `https://factuflash.com.ar` respondió HTTP 200 el 4 de diciembre de 2026 y mostró el título “FactuFlash · Tu negocio, en orden”. Esa comprobación confirma que carga la página pública; no prueba el inicio de sesión, las operaciones internas ni la emisión fiscal. La configuración de Android contiene una dirección de API; eso por sí solo no demuestra que el servicio esté disponible. El flujo más reciente de despliegue, la [ejecución 32](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698311), falló al subir archivos por SCP: el registro informa que faltan una clave SSH privada o una contraseña. No se copiaron archivos y se omitieron la instalación y la compilación remotas. Para habilitar el despliegue hay que configurar `VPS_HOST` y una credencial SSH en los secretos de Actions, sin incluir sus valores en la documentación. No se afirma que el sistema funcione en producción.

## Historia de GitHub

El repositorio web nuevo muestra dos ejecuciones de Actions con fallas; esas ejecuciones no son commits. El historial visible en GitHub corresponde a los commits efectivamente subidos a cada repositorio. El repositorio Android se publicó aparte y no mezcla archivos ni historial con el web. No se reconstruyeron como hechos los commits que no pudieron recuperarse del usuario anterior.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** la lista institucional se cotejó con la documentación del proyecto. Este archivo resume qué tiene evidencia y qué sigue pendiente; falta la revisión del tutor.
- **Instalación Android:** descargar el APK del run 22, instalarlo en teléfono o emulador y registrar una prueba visual del WebView Turnstile y del acceso.
- **Cuenta de evaluación:** probar el recorrido de acceso y consultas con cuentas temporales por rol; no publicar credenciales privadas.
- **Prueba integral:** recorrer en una misma instalación web y Android las operaciones que se vayan a mostrar en la defensa.
- **ARCA:** probar la emisión real solo si se cuenta con credenciales, certificados y punto de venta autorizados; hasta entonces, se describe como pendiente de validación.
- **Flujos web:** recorrer el inicio de sesión y las operaciones principales en la instalación local con la cuenta que crea el seeder. La portada pública respondió HTTP 200, pero el inicio de sesión de producción sigue sin probarse.
- **Documento final:** el borrador integral de 15 páginas se revisó visualmente. Las fuentes técnicas están en Markdown dentro del repositorio; falta colocar aquí una exportación PDF final y recibir revisión/aprobación del tutor.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
