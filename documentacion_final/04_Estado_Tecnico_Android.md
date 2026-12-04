# Estado técnico de FactuFlash Móvil

**Revisión:** 4 de diciembre de 2026  
**Autor:** Ulises Roig

## Repositorios y descarga

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación móvil Android: https://github.com/roycttic-ux/FactuFlashMovil
- APK de evaluación en español: [descarga directa](https://raw.githubusercontent.com/roycttic-ux/FactuFlashMovil/main/releases/FactuFlash-Movil-debug-es-2026-12-04.apk) · [commit que la publica](https://github.com/roycttic-ux/FactuFlashMovil/commit/c691558)

Los repositorios son independientes. La app móvil nativa en Java consume la API REST del backend web.

## Funciones revisadas

Android permite iniciar sesión y consultar el panel, los productos, los clientes y las facturas de una cuenta existente. El registro lleva al formulario web. En el código revisado, Android no crea, edita ni elimina facturas.

La app no permite tomar, elegir, subir ni guardar fotos de productos. El logo de `app/src/main/res/drawable/logo.png` es un recurso gráfico empaquetado dentro del APK, no una foto de usuario.

## APK y pruebas

El archivo publicado es `FactuFlash-Movil-debug-es-2026-12-04.apk`. Es una compilación de depuración, compatible con Android 7.0 o posterior y requiere Internet. No es una versión de tienda y no está firmada para distribución.

Luego de traducir las etiquetas visibles, Gradle completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`. La copia descargada desde GitHub coincide con la local: 7.287.440 bytes y SHA-256 `1bd8beb11c5eed1b1dd2120bf2b332028c8e6feaf420e3f837a152d215f71663`.

No había un teléfono ni un emulador conectado durante la revisión. La instalación y la prueba visual en un dispositivo siguen pendientes. La URL de API configurada tampoco prueba por sí sola que el servidor esté disponible.

## Datos, fotos e infraestructura

En la web, los datos estructurados se guardan en MySQL. Laravel almacena las fotos de productos en `api/storage/app/public/products/` y los logos de empresa en `api/storage/app/public/logos/`; la base conserva las rutas. En Docker, MySQL persiste en `db_data` y el almacenamiento de Laravel en `api_storage`.

Android, en la versión revisada, no carga fotos ni tiene una carpeta de imágenes de usuario. Su logo está dentro de los recursos del APK.

La API y la web se componen con Docker, Laravel/PHP-FPM, MySQL, Nginx y un servicio de tareas programadas. La portada pública respondió HTTP 200; eso no prueba los flujos autenticados, la API ni la emisión fiscal en producción.

## Límites para explicar en la defensa

- Presentar Android como cliente de consulta conectado a la API, no como un sistema móvil con las mismas operaciones que la web.
- No afirmar que Android emite facturas o sube fotos.
- Describir la emisión real ante ARCA como pendiente de validación con credenciales y punto de venta autorizados.
- No presentar el APK de depuración como versión final de distribución.
- Instalar el APK y registrar una prueba visual antes de afirmar que se validó en teléfono o emulador.
