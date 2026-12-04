# Estado técnico de FactuFlash Móvil

**Revisión:** 4 de diciembre de 2026  
**Autor:** Ulises Roig

## Repositorios y descarga

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación móvil Android: https://github.com/roycttic-ux/FactuFlashMovil
- El APK actual y los informes están en el artefacto `apk-y-pruebas-factuflash-movil` de la [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Vence el 3 de enero de 2027.
- El APK guardado en `releases/` es anterior a la integración de Turnstile.

Los repositorios son independientes. La app móvil nativa en Java consume la API REST del backend web.

## Funciones revisadas

El código incluye pantallas para iniciar sesión y consultar el panel, productos, clientes y facturas. El registro lleva al formulario web. Android no crea, edita ni elimina facturas.

La prueba en CI completó un recorrido instrumentado de interfaz en emulador Android además de probar la API con una cuenta ficticia. No equivale a una revisión en teléfono físico ni valida el servicio de producción.

La app no permite tomar, elegir, subir ni guardar fotos de productos. El logo de `app/src/main/res/drawable/logo.png` es un recurso gráfico empaquetado en el APK, no una foto de usuario.

## APK y pruebas

La [ejecución 24 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) completó compilación, pruebas unitarias, revisión estática, recorrido de API y prueba instrumentada de pantallas en emulador. La API se ejecutó localmente con SQLite temporal, datos ficticios y claves de prueba Turnstile. El artefacto contiene el APK preparado para evaluación y los informes.

El APK es una compilación de depuración para Android 7.0 o posterior, requiere Internet y no está firmado para distribución. La prueba de CI no usó la API productiva ni una cuenta real. El APK guardado en `releases/FactuFlash-Movil-debug-es-2026-12-04.apk` es anterior a Turnstile; su SHA-256 es `1bd8beb11c5eed1b1dd2120bf2b332028c8e6feaf420e3f837a152d215f71663`.

La [guía de validación Android](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/docs/VALIDACION.md) detalla el alcance y los pendientes de la prueba.

## Datos, fotos e infraestructura

En la web, los datos estructurados se guardan en MySQL. Laravel almacena las fotos de productos en `api/storage/app/public/products/` y los logos de empresa en `api/storage/app/public/logos/`; la base conserva las rutas. En Docker, MySQL persiste en `db_data` y el almacenamiento de Laravel en `api_storage`.

Android no carga fotos ni tiene una carpeta de imágenes de usuario. Su logo está dentro de los recursos del APK. La integración de Turnstile se integró en `main` en el commit `941ab22`.

La API y la web usan Docker Compose con MySQL, Laravel/PHP-FPM, Nginx y tareas programadas. Nginx sirve la interfaz y deriva las solicitudes a la API. La portada pública respondió HTTP 200, lo que no prueba los flujos autenticados, la API ni la emisión fiscal en producción.

## Límites para explicar en la defensa

- Presentar Android como cliente de consulta conectado a la API, no como una app que ofrece las mismas operaciones que la web.
- No afirmar que Android emite facturas o sube fotos.
- Describir la emisión real ante ARCA como pendiente de validación con credenciales y punto de venta autorizados.
- No presentar el APK de depuración como versión final de distribución.
- Indicar que se probó el recorrido automatizado en emulador; completar la instalación en teléfono físico si se requiere evidencia adicional.