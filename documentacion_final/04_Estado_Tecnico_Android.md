# Estado técnico de FactuFlash Móvil

**Revisión:** 4 de diciembre de 2026  
**Autor:** Ulises Roig

## Repositorios y descarga

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación móvil Android: https://github.com/roycttic-ux/FactuFlashMovil
- APK anterior publicado en `main`: [descarga directa](https://raw.githubusercontent.com/roycttic-ux/FactuFlashMovil/main/releases/FactuFlash-Movil-debug-es-2026-12-04.apk). El [run 21](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47349464056) contiene el APK actualizado de la rama de acceso móvil.

Los repositorios son independientes. La app móvil nativa en Java consume la API REST del backend web.

## Funciones revisadas

El código incluye pantallas para iniciar sesión y consultar el panel, productos, clientes y facturas. El registro lleva al formulario web. Android no crea, edita ni elimina facturas. La prueba en CI cubrió el modelo de datos del login y el contrato de la API por separado; no recorrió la interfaz móvil.

La app no permite tomar, elegir, subir ni guardar fotos de productos. El logo de `app/src/main/res/drawable/logo.png` es un recurso gráfico empaquetado dentro del APK, no una foto de usuario.

## APK y pruebas

El archivo publicado es `FactuFlash-Movil-debug-es-2026-12-04.apk`. Es una compilación de depuración, compatible con Android 7.0 o posterior y requiere Internet. No es una versión de tienda y no está firmada para distribución.

El run 21 de GitHub Actions completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`. También comprobó el login y las consultas a la API con una cuenta ficticia, el token de prueba de Turnstile y una SQLite temporal. El APK producido se compila con la URL y la clave pública predeterminadas del servicio.

No se completó una prueba visual en un teléfono o emulador. Los intentos instrumentados de GitHub Actions fallaron durante el arranque del emulador, antes de llegar a la interfaz. La prueba automatizada de la API no valida el WebView Turnstile, una cuenta real ni el servicio de producción.

## Datos, fotos e infraestructura

En la web, los datos estructurados se guardan en MySQL. Laravel almacena las fotos de productos en `api/storage/app/public/products/` y los logos de empresa en `api/storage/app/public/logos/`; la base conserva las rutas. En Docker, MySQL persiste en `db_data` y el almacenamiento de Laravel en `api_storage`.

Android no carga fotos ni tiene una carpeta de imágenes de usuario. Su logo está dentro de los recursos del APK. El cambio de Turnstile está en la rama `fix/android-turnstile-login`, separada del repositorio web y todavía no integrada en `main`.

La API y la web se componen con Docker, Laravel/PHP-FPM, MySQL, Nginx y un servicio de tareas programadas. La portada pública respondió HTTP 200; eso no prueba los flujos autenticados, la API ni la emisión fiscal en producción.

## Límites para explicar en la defensa

- Presentar Android como cliente de consulta conectado a la API, no como un sistema móvil con las mismas operaciones que la web.
- No afirmar que Android emite facturas o sube fotos.
- Describir la emisión real ante ARCA como pendiente de validación con credenciales y punto de venta autorizados.
- No presentar el APK de depuración como versión final de distribución.
- Instalar el APK y registrar una prueba visual antes de afirmar que se validó en teléfono o emulador.
