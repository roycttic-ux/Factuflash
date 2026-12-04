# Estado de verificación de FactuFlash

**Revisión realizada:** 4 de diciembre de 2026  
**Repositorio web:** https://github.com/roycttic-ux/Factuflash  
**Repositorio Android:** https://github.com/roycttic-ux/FactuFlashMovil  
**Alcance:** código web y Android, repositorios y registros de GitHub disponibles en esta revisión.

## Confirmado en el repositorio web

- La interfaz está hecha con Vue 3, TypeScript y Vite.
- La API requiere Laravel 12 y PHP 8.2.
- La configuración de MySQL usa el prefijo `fy_`.
- El flujo de fotos de producto guarda archivos en `api/storage/app/public/products/`.
- El flujo del logo de empresa guarda archivos en `api/storage/app/public/logos/`.
- Docker Compose declara cuatro servicios: MySQL, API, Nginx y tareas programadas. Los volúmenes persistentes se llaman `db_data` y `api_storage`.
- Nginx sirve la interfaz y recibe las solicitudes dirigidas a la API.
- Los diagramas enlazados en el índice están en Lucid. El modelo ER y el de clases se describen como conceptuales.
- La documentación web y móvil está redactada en español y describe ambos repositorios por separado.

## Confirmado en el repositorio Android

- El cliente es una aplicación nativa Java y está en un repositorio independiente del web.
- La versión revisada permite iniciar sesión y consultar panel, productos, clientes y facturas mediante la API REST. El registro deriva al formulario web.
- Android no emite, edita ni elimina facturas en el código revisado.
- La app no permite tomar, seleccionar, guardar ni subir fotos de productos. El logo es un recurso gráfico incluido en el APK.
- El repositorio publicado tiene la rama `main`. Los commits de preparación y documentación son `79b6636` y `855ac79`.
- La compilación local completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`; algunas tareas de prueba estaban marcadas como `UP-TO-DATE`.
- GitHub aloja el prelanzamiento [debug-2026-12-04](https://github.com/roycttic-ux/FactuFlashMovil/releases/tag/debug-2026-12-04) y el archivo [FactuFlash-Movil-debug.apk](https://github.com/roycttic-ux/FactuFlashMovil/releases/download/debug-2026-12-04/FactuFlash-Movil-debug.apk). GitHub informa un tamaño de 7.270.819 bytes y SHA-256 `33a1b691c8cae959f6d7af547d35194c6c9c02e6209fd19d1cb7cf6b977db90f`, coincidente con el archivo local revisado.
- El APK es de depuración, requiere Android 7.0 o superior e Internet, y no está firmado con clave de distribución. No es una versión de tienda.
- No había teléfono ni emulador conectado. La instalación y la prueba visual en un dispositivo no están verificadas.

## Despliegue

No hay una ejecución exitosa de despliegue web verificada en esta revisión. Los registros disponibles muestran intentos que no completaron la instalación y compilación. La API de GitHub no muestra despliegues registrados para el repositorio web. Puede existir un servidor configurado fuera de GitHub, pero su disponibilidad no se confirmó desde el material revisado.

La configuración de Android contiene una dirección de API, pero eso por sí solo no demuestra disponibilidad del servidor. No se afirma que el sistema esté desplegado ni que funcione en producción.

## Historia de GitHub

El repositorio web nuevo muestra dos ejecuciones de Actions con fallas; esas ejecuciones no son commits. El historial visible en GitHub corresponde a los commits efectivamente subidos a cada repositorio. El repositorio Android se publicó aparte y no mezcla archivos ni historial con el web. No se reconstruyeron como hechos los commits que no pudieron recuperarse del usuario anterior.

## Pendiente de comprobar para cerrar la entrega

- **Consigna oficial:** comparar punto por punto el PDF “Lista de entregables” con la documentación final. No se pudo leer el archivo local desde esta sesión; no se da ningún requisito por cumplido solo por tener un título parecido.
- **Instalación Android:** instalar el APK y registrar una prueba visual en teléfono o emulador.
- **Cuenta de evaluación:** probar el recorrido de acceso y consultas con una cuenta disponible; no publicar credenciales privadas.
- **Prueba integral:** recorrer en una misma instalación web y Android las operaciones que se vayan a mostrar en la defensa.
- **ARCA:** probar la emisión real solo si se cuenta con credenciales, certificados y punto de venta autorizados; hasta entonces, se describe como pendiente de validación.
- **Despliegue web:** verificar la configuración del entorno y obtener evidencia de una publicación exitosa.
- **Documento final:** revisar cada entregable indicado en la consigna, compilar el PDF definitivo y comprobar su diseño en todas las páginas.

No se marca como cumplido ningún punto que todavía no tenga una comprobación directa.
