# Estado de verificación de FactuFlash

**Revisión realizada:** 4 de diciembre de 2026  
**Repositorio web y API:** https://github.com/roycttic-ux/Factuflash  
**Repositorio Android:** https://github.com/roycttic-ux/FactuFlashMovil  
**Alcance:** revisión de código, documentación y ejecuciones de GitHub Actions disponibles.

## Confirmado en el repositorio web

- La interfaz está hecha con Vue 3, TypeScript y Vite.
- La API requiere Laravel 12 y PHP 8.2.
- La configuración de MySQL usa el prefijo `fy_`.
- El flujo de fotos de producto guarda archivos en `api/storage/app/public/products/`.
- El flujo del logo de empresa guarda archivos en `api/storage/app/public/logos/`.
- Docker Compose declara MySQL, API, Nginx y tareas programadas. Los volúmenes persistentes se llaman `db_data` y `api_storage`.
- Nginx sirve la interfaz y recibe las solicitudes dirigidas a la API.
- La documentación enlaza diagramas editables en Lucid. Los modelos ER y de clases se describen como conceptuales.
- Web/API y Android se mantienen en repositorios separados y la documentación está en español.
- La [ejecución 3 de GitHub Actions para web y API](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323) pasó las 108 pruebas de Laravel (430 aserciones), compiló la interfaz Vue para producción y ejecutó las migraciones y el seeder local. Estas comprobaciones no reemplazan recorridos manuales de aceptación.
- La suite local del 4 de diciembre de 2026, con XAMPP PHP 8.2 y DB_CONNECTION=sqlite / DB_DATABASE=:memory:, aprobó 109 pruebas y 432 aserciones. No es una prueba de producción ni de aceptación manual.

## Confirmado en el repositorio Android

- El cliente es una aplicación nativa Java en su propio repositorio.
- Permite el acceso y la consulta del panel, productos, clientes y facturas mediante la API REST. El registro deriva al formulario web. Android no crea, edita ni elimina facturas.
- La app no toma, selecciona, guarda ni sube fotos de productos. El logo es un recurso gráfico incluido en el APK.
- La integración de Turnstile y el envío de `captcha_token` están en `main`, commit `941ab22`.
- La [ejecución 24 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) completó compilación, pruebas unitarias, revisión estática, consultas de la API con base SQLite temporal y pruebas instrumentadas de interfaz en un emulador Android.
- La prueba usó cuenta ficticia, API local y claves de prueba Turnstile. No usó cuentas ni datos de producción.
- El artefacto de evaluación contiene el APK actual y los informes. Está disponible hasta el 3 de enero de 2027. Es una compilación de depuración sin firma de distribución.

## Despliegue

La portada de `https://factuflash.com.ar` respondió HTTP 200 el 4 de diciembre de 2026 y mostró el título “FactuFlash · Tu negocio, en orden”. Eso confirma que la página pública carga; no prueba el inicio de sesión, las operaciones internas ni la emisión fiscal.

El flujo más reciente de despliegue, la [ejecución 32](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698311), falló al subir archivos por SCP: el registro informa que faltan una clave SSH privada o una contraseña. No se copiaron archivos y se omitieron la instalación y la compilación remotas. Para habilitar el despliegue hay que configurar `VPS_HOST` y una credencial SSH en los secretos de Actions, sin incluir sus valores en la documentación. No se afirma que el sistema funcione en producción.

## Historial de GitHub

El repositorio público [IIulixesII/Tp_Facturacion](https://github.com/IIulixesII/Tp_Facturacion) conserva commits de un trabajo previo en PHP descrito como facturación de consumo eléctrico. Ese repositorio es un antecedente con otra tecnología y otro alcance; no es el historial Git de la versión actual y no se mezclaron sus commits con los repositorios nuevos. La versión web actual registra la importación del estado existente el 14 de noviembre de 2026 ([commit](https://github.com/roycttic-ux/Factuflash/commit/efe010d8caa0590c31086d87affcd0b81a9a1008)). El cronograma del proyecto separa esos antecedentes y deja sin adjudicar los meses para los que no hay evidencia.

## Pendientes para cerrar la entrega

- Recibir la revisión del tutor y confirmar si solicita cambios de formato o alcance.
- Instalar el APK actual en un teléfono físico y registrar una revisión visual, además de la prueba en emulador ya realizada.
- Hacer la demostración con una cuenta temporal habilitada para evaluación. No publicar credenciales privadas.
- Recorrer en una misma instalación web y Android las operaciones que se presentarán en la defensa.
- Probar la emisión real ante ARCA solo si se cuenta con credenciales, certificados y punto de venta autorizados. Hasta entonces, describirla como pendiente.
- Recorrer manualmente las operaciones web y el inicio de sesión local con la cuenta que crea el seeder. La página pública responde, pero no se ha confirmado el acceso de producción.
- Generar el PDF con el flujo `Generar informe PDF` y revisar visualmente su paginación, enlaces y diagramas antes de presentarlo. La lista oficial de entregables debe cotejarse contra el archivo generado.

No se da por cumplido ningún punto que todavía no tenga evidencia directa.

