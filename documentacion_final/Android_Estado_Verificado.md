# Estado técnico de FactuFlash Móvil

**Revisión:** 4 de diciembre de 2026  
**Responsable:** Ulises Roig

## Repositorio y alcance

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación Android: https://github.com/roycttic-ux/FactuFlashMovil
- Los códigos se mantienen en repositorios separados. La app Java consume la API Laravel.
- La aplicación permite autenticarse y consultar panel, productos, clientes y facturas. No crea ni modifica facturas y no permite cargar fotos.

## Compilación y prueba automatizada

La ejecución [24 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) finalizó correctamente con compilación, pruebas y validaciones Android, incluida una prueba de interfaz en emulador. La prueba usa la API local con SQLite del backend de evaluación y Turnstile simulado. Esa base contiene usuarios ficticios por rol, pero pertenece al entorno de desarrollo; no comprueba el servidor de producción, la integración externa real ni cuentas de evaluación del sitio público.

El APK se obtiene como artefacto de esa ejecución con ID `15852658103`. GitHub conserva el artefacto hasta el 3 de enero de 2027. Es una compilación de evaluación/depuración, no una versión de tienda. Tras su vencimiento se puede volver a generar desde el repositorio y descargar desde Actions.

**Pendiente:** instalarlo en un teléfono físico, probarlo en una red real y registrar capturas/resultado con fecha y modelo del dispositivo. La prueba de emulador automatizada no reemplaza esa validación.

## Datos, imágenes e infraestructura

En la web, MySQL guarda la información estructurada. Laravel guarda las imágenes de productos en `api/storage/app/public/products/` y los logos comerciales en `api/storage/app/public/logos/`; la base conserva las rutas. En Docker, los datos de MySQL persisten en `db_data` y los archivos Laravel en `api_storage`.

Android no selecciona, captura, sube ni guarda fotos comerciales. El logo de la aplicación es un recurso empaquetado en el APK (`app/src/main/res/drawable/logo.png`). El respaldo de MySQL por sí solo no incluye los archivos de `api_storage`; una copia completa debe considerar ambos volúmenes. No hay una restauración documentada como probada.

## Límites de validación

La web API tiene una ejecución de CI con 108 pruebas y 430 aserciones ([ejecución 3](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323)). La portada y acceso público respondieron HTTP 200 en la revisión registrada, pero no se probaron credenciales ni operaciones de la demo. El último despliegue falló antes de copiar los archivos al servidor por falta de credenciales SSH configuradas.

La integración fiscal se ha probado con respuestas simuladas según la suite; no se afirma una autorización de comprobante en ARCA producción. Tampoco se considera probado el cobro real de Mercado Pago. Las credenciales de evaluación por rol siguen pendientes de creación y validación.

