# Guía para explicar FactuFlash en la exposición

Esta guía acompaña los diagramas y la documentación técnica del repositorio web. Está escrita para explicar el proyecto con palabras propias; conviene practicar cada punto mirando el sistema y el código.

## Explicación inicial

FactuFlash es un sistema de facturación que reúne una aplicación web, una API y una base de datos. El usuario trabaja desde el navegador. La interfaz Vue envía solicitudes a Laravel; la API valida quién inició sesión, aplica las reglas de cada operación y consulta MySQL.

La aplicación Android es un proyecto independiente. Esta guía no atribuye funciones al móvil que no se hayan comprobado en su código.

## Cómo presentar los diagramas

### Casos de uso

Este diagrama muestra qué tareas puede realizar cada actor desde el sistema: ingresar, administrar productos y clientes, registrar facturas y consultar información. En la exposición, elegí un caso y contá el recorrido completo: quién lo inicia, qué datos necesita y qué resultado espera.

### Modelo entidad-relación

Sirve para conversar sobre los datos y sus relaciones: usuarios y configuración, productos, clientes, facturas e ítems de factura. El diagrama disponible es conceptual. El esquema que ejecuta la aplicación se define en las migraciones de `api/database/migrations`; el diagrama no reemplaza esa fuente.

### Modelo de clases

Resume responsabilidades y relaciones del modelo orientado a objetos. Por ejemplo, los controladores reciben solicitudes y los modelos representan datos que Laravel consulta o guarda. Es una vista conceptual del diseño.

### Arquitectura

Ubica las piezas que trabajan juntas: navegador, frontend Vue, API Laravel, base MySQL y almacenamiento de archivos. En Docker, Nginx recibe el tráfico y deriva las llamadas de API al servicio Laravel.

### Componentes

Muestra los módulos principales y cómo se conectan. Conviene explicar el límite entre la interfaz (presentación), la API (reglas y validaciones) y la persistencia (base y archivos).

## Recorrido funcional para mostrar

1. Iniciar sesión en una instalación local de evaluación.
2. Abrir productos y explicar los datos de una ficha.
3. Mostrar clientes y su asociación con la cuenta propietaria.
4. Abrir facturas y explicar que una factura agrupa ítems y datos de emisión.
5. Mostrar el PDF o la exportación disponibles en la aplicación web.
6. Explicar que el panel obtiene sus indicadores desde la API.
7. Mostrar configuración de empresa y explicar el envío del logo.

La API también declara rutas de caja, cajeros, consultas de padrón, ARCA y dispositivos de cobro. Presentá solo los flujos que puedas ejecutar correctamente durante la defensa.

## Fotos y archivos

Cuando se sube el logo, Laravel guarda el archivo bajo `api/storage/app/public/logos/`. Las imágenes de productos se guardan bajo `api/storage/app/public/products/`. MySQL conserva las rutas para que el sistema encuentre los archivos.

En Docker, esos archivos persisten en el volumen `api_storage`. Nginx lee el volumen para servirlos. Si se respalda solo MySQL, no se respaldan las imágenes; si se respaldan solo los archivos, no quedan las rutas y datos que los relacionan.

Para Android, describí por separado dónde guarda la app una foto antes de enviarla y qué endpoint la recibe. Ese detalle requiere revisar el código móvil.

## Infraestructura en una frase

Docker Compose coordina MySQL, Laravel/PHP-FPM, Nginx y el proceso de tareas programadas. El frontend se compila con Node y queda servido por Nginx; no requiere un servidor Node permanente para atender usuarios en producción.

## Preguntas que pueden hacer

**¿Qué pasa cuando se guarda un producto?**  
La interfaz envía los datos a la API. Laravel valida la solicitud, guarda los datos del producto y, si se adjuntó una imagen, la almacena en el disco público y conserva la ruta.

**¿Dónde se guarda la factura?**  
Los datos se guardan en las tablas de MySQL. La aplicación genera el PDF a partir de esos datos cuando se solicita su descarga.

**¿Qué diferencia hay entre el frontend y la API?**  
El frontend muestra las pantallas y envía solicitudes. La API aplica validaciones y reglas, controla el acceso y se comunica con la base.

**¿El diagrama ER es igual a la base real?**  
No necesariamente. El disponible es conceptual; para conocer el esquema instalado se revisan las migraciones vigentes.

**¿La emisión con ARCA funciona en producción?**  
El repositorio incluye funciones de integración y configuración. La emisión real requiere credenciales, certificados, punto de venta y validación en el entorno correspondiente. No debe afirmarse que está habilitada sin probar ese recorrido con autorización.

**¿La app móvil hace lo mismo que la web?**  
No se puede afirmar hasta comparar sus pantallas y operaciones con el código Android. Son repositorios y aplicaciones separados.

## Antes de exponer

- Prepará una base y un usuario de prueba locales; no uses credenciales de producción.
- Probá el recorrido que vas a mostrar y tené una alternativa si falla Internet o un servicio externo.
- Tené a mano el repositorio web, el Android por separado y los diagramas editables.
- Diferenciá lo implementado de lo que depende de configuración externa o validación pendiente.
