# Guía para explicar FactuFlash en la exposición

Esta guía acompaña los diagramas y la documentación técnica. Está escrita para explicar el proyecto con palabras propias; practicá cada punto mirando el sistema y el código.

## Explicación inicial

FactuFlash es un sistema de gestión con una aplicación web, una API y una aplicación Android. La interfaz web Vue envía solicitudes a Laravel; la API valida el acceso, aplica las reglas y consulta MySQL. La app Android es un cliente separado que consulta la misma API.

Los proyectos están en repositorios independientes:

- Web y API: https://github.com/roycttic-ux/Factuflash
- Android: https://github.com/roycttic-ux/FactuFlashMovil

## Cómo presentar los diagramas

### Casos de uso

El [diagrama actualizado en Lucid](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt) muestra quién usa cada función: el usuario del comercio inicia sesión, consulta el panel y gestiona productos, clientes y facturas; el administrador gestiona usuarios y tiene tareas de caja, configuración e integración. Para actualizar precios, el usuario consulta el índice de ArgentinaDatos y confirma el ajuste sugerido. Mercado Pago y ARCA/WSFE aparecen como servicios externos. El usuario móvil inicia sesión y consulta. Si te preguntan por una operación, explicá quién la inicia, qué resultado espera y en qué aplicación está disponible. Android no crea ni modifica facturas.

### Modelo entidad-relación

Los dos [diagramas ER actuales en Lucid](https://github.com/roycttic-ux/Factuflash/blob/main/documentacion_final/03_DIAGRAMAS/README_Lucid.md) se cotejaron con las migraciones de `api/database/migrations`. Uno muestra usuarios, productos, destinatarios, facturas, renglones, pagos y terminales; el otro, configuración, suscripciones y envíos fiscales. Son vistas parciales del modelo de negocio: no incluyen todas las tablas del framework.

Para explicar las relaciones, seguí el encabezado de `invoices` hasta sus `invoice_items`: una factura puede tener varios renglones y cada renglón referencia un producto. `recipient_id` puede quedar vacío, así que la factura no siempre requiere un destinatario registrado. Los cajeros son usuarios con `role=cashier` vinculados al titular mediante `owner_id`; no hay una tabla separada llamada `cashiers`.

### Modelo de clases

Resume responsabilidades y relaciones del diseño orientado a objetos. Por ejemplo, los controladores reciben solicitudes y los modelos representan datos que Laravel consulta o guarda. Es una vista conceptual.

### Arquitectura

Ubica las piezas: navegador, frontend Vue, API Laravel, MySQL y almacenamiento de archivos. En la web, Vue envía una solicitud HTTP a Laravel; Sanctum y los controles de permisos autorizan el acceso, Laravel aplica las reglas y consulta o actualiza MySQL. La respuesta JSON vuelve a Vue. Android es otro cliente: usa Retrofit y Gson para pedir datos a la API y mostrarlos. En Docker, Nginx recibe el tráfico web y comunica las solicitudes con PHP-FPM/Laravel. Las imágenes web se guardan en `api/storage/app/public/products/` y los logos en `api/storage/app/public/logos/`; el volumen `api_storage` conserva esos archivos. MySQL guarda las rutas, no los archivos de imagen.

### Componentes

Muestra los módulos y cómo se conectan. Explicá el límite entre la interfaz, las reglas y validaciones de la API y la persistencia de datos y archivos.

## Recorrido para mostrar

1. Iniciar sesión en la instalación local de evaluación.
   Para los perfiles disponibles en local, consultá la [guía de cuentas de prueba](05_Cuentas_Prueba_Locales.md); no uses estas cuentas en el sitio público.
2. Abrir productos y explicar los datos de una ficha.
3. Mostrar clientes y su asociación con la cuenta propietaria.
4. Abrir facturas y explicar que una factura agrupa ítems y datos de emisión.
5. Mostrar la descarga de PDF disponible en la web, si el recorrido está preparado.
6. Explicar que el panel obtiene sus indicadores desde la API.
7. Mostrar la configuración de empresa y explicar el envío del logo.
8. Si se muestra Android, descargar el APK actual del artefacto en la [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). El CI comprobó pantallas en emulador, API local y datos ficticios. Android consulta panel, productos, clientes y facturas; no emite, edita ni elimina facturas. El archivo de `releases/` es anterior a Turnstile.

La API también declara rutas de caja, cajeros, consultas de padrón, ARCA y dispositivos de cobro. Presentá solo los recorridos que puedas ejecutar. Una ruta en el código no demuestra que una integración externa esté configurada o aprobada.

## Fotos y archivos

Cuando se sube el logo desde la web, Laravel guarda el archivo en `api/storage/app/public/logos/`. Las imágenes de productos se guardan en `api/storage/app/public/products/`. MySQL conserva las rutas para que el sistema encuentre los archivos.

En Docker, los archivos persisten en el volumen `api_storage`. Nginx lee ese volumen para servirlos. Un respaldo completo necesita tanto MySQL como las imágenes: respaldar solo uno deja incompleta la información.

La app Android revisada no permite tomar, elegir ni subir fotos. El logo de la app es un recurso incluido en el APK, no una foto guardada por el usuario.

## Infraestructura

Docker Compose coordina MySQL, Laravel/PHP-FPM, Nginx y las tareas programadas. El frontend se compila con Node y Nginx sirve los archivos resultantes; Node no queda como servidor permanente de la web. Android es un cliente aparte y necesita conexión a la API.

## Preguntas posibles

**¿Qué pasa cuando guardo un producto desde la web?**  
La interfaz envía los datos a la API. Laravel valida la solicitud, guarda el producto y, si se adjuntó una imagen, la almacena y registra su ruta.

**¿Dónde se guarda una factura?**  
Los datos se guardan en MySQL. La aplicación genera un PDF a partir de esos datos cuando se solicita su descarga.

**¿Qué diferencia hay entre el frontend y la API?**  
El frontend presenta las pantallas y envía solicitudes. La API valida, aplica reglas, controla el acceso y se comunica con la base.

**¿El diagrama ER es igual a toda la base real?**  
No. Los dos diagramas Lucid representan tablas de negocio cotejadas con las migraciones, pero dejan afuera tablas del framework y otras tablas que no hacen falta para explicar el flujo principal.

**¿La emisión con ARCA funciona en producción?**  
El repositorio incluye funciones de integración y configuración. La emisión real necesita credenciales, certificados y punto de venta autorizados, además de una prueba en el entorno correspondiente. No se debe afirmar que está habilitada sin comprobarlo.

**¿La app móvil hace lo mismo que la web?**  
No. Android permite consultar panel, productos, clientes y facturas. No emite, edita ni elimina facturas y deriva el registro al formulario web.

**¿Dónde guarda fotos Android?**  
Esta versión no tiene una función para cargar fotos. El logo está empaquetado como recurso dentro del APK.

## Antes de exponer

- Prepará la base local y un usuario de prueba; no uses credenciales de producción.
- Probá los recorridos que vas a mostrar y tené una alternativa si falla Internet o un servicio externo.
- Tené a mano los [dos repositorios](../README.md) y los [diagramas editables](03_DIAGRAMAS/README_Lucid.md).
- Descargá el APK desde la [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). El artefacto vence el 3 de enero de 2027.
- Diferenciá lo que está implementado de lo que depende de una configuración externa o sigue pendiente de validación.
