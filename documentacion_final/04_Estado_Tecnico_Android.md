# Estado técnico de FactuFlash Móvil

**Revisión:** 4 de diciembre de 2026  
**Autor:** Ulises Roig

## Repositorios y descarga

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación móvil Android: https://github.com/roycttic-ux/FactuFlashMovil
- APK de evaluación: [descarga directa](https://github.com/roycttic-ux/FactuFlashMovil/releases/download/debug-2026-12-04/FactuFlash-Movil-debug.apk) · [notas de la versión](https://github.com/roycttic-ux/FactuFlashMovil/releases/tag/debug-2026-12-04)

Los repositorios son independientes. La app móvil nativa en Java consume la API REST del backend web.

## Funciones revisadas

Android permite iniciar sesión y consultar el panel, los productos, los clientes y las facturas de una cuenta existente. El registro lleva al formulario web. En el código revisado, Android no crea, edita ni elimina facturas.

La app no permite tomar, elegir, subir ni guardar fotos de productos. El logo de `app/src/main/res/drawable/logo.png` es un recurso gráfico empaquetado dentro del APK, no una foto de usuario.

## APK y pruebas

El archivo publicado es `FactuFlash-Movil-debug.apk`. Es una compilación de depuración, compatible con Android 7.0 o posterior y requiere Internet. No es una versión de tienda y no está firmada para distribución.

Gradle completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`; algunas tareas de prueba estaban marcadas `UP-TO-DATE`. El APK local fue revisado como archivo ZIP válido, con manifiesto Android y código DEX. GitHub informa el tamaño de 7.270.819 bytes y SHA-256 `33a1b691c8cae959f6d7af547d35194c6c9c02e6209fd19d1cb7cf6b977db90f`.

No había un teléfono ni un emulador conectado durante la revisión. La instalación y la prueba visual en un dispositivo siguen pendientes. La URL de API configurada tampoco prueba por sí sola que el servidor esté disponible.

## Datos, fotos e infraestructura

En la web, los datos estructurados se guardan en MySQL. Laravel almacena las fotos de productos en `api/storage/app/public/products/` y los logos de empresa en `api/storage/app/public/logos/`; la base conserva las rutas. En Docker, MySQL persiste en `db_data` y el almacenamiento de Laravel en `api_storage`.

Android, en la versión revisada, no carga fotos ni tiene una carpeta de imágenes de usuario. Su logo está dentro de los recursos del APK.

La API y la web se componen con Docker, Laravel/PHP-FPM, MySQL, Nginx y un servicio de tareas programadas. Los registros públicos revisados no prueban un despliegue web exitoso ni que el servicio esté disponible en producción.

## Límites para explicar en la defensa

- Presentar Android como cliente de consulta conectado a la API, no como un sistema móvil con las mismas operaciones que la web.
- No afirmar que Android emite facturas o sube fotos.
- Describir la emisión real ante ARCA como pendiente de validación con credenciales y punto de venta autorizados.
- No presentar el APK debug como versión final de distribución.
- Instalar el APK y registrar una prueba visual antes de afirmar que se validó en teléfono o emulador.
