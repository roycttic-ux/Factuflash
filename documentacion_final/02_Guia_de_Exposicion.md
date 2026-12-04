# Guía para explicar FactuFlash en la exposición

Esta guía acompaña los diagramas y la documentación técnica. Está escrita para explicar el proyecto con palabras propias; conviene practicar cada punto mirando el sistema y el código.

## Explicación inicial

FactuFlash es un sistema de facturación con una aplicación web, una API y una aplicación Android. La interfaz web Vue envía solicitudes a Laravel; la API valida quién inició sesión, aplica las reglas de cada operación y consulta MySQL. La app Android es un cliente separado que consulta la misma API.

Los proyectos están en repositorios independientes:

- Web y API: https://github.com/roycttic-ux/Factuflash
- Android: https://github.com/roycttic-ux/FactuFlashMovil

## Cómo presentar los diagramas

### Casos de uso

Este diagrama muestra qué tareas puede realizar cada actor desde el sistema: ingresar, administrar productos y clientes, registrar facturas y consultar información. En la exposición, elegí un caso y contá el recorrido completo: quién lo inicia, qué datos necesita y qué resultado espera. Aclarar qué operaciones están disponibles desde web y cuáles desde móvil.

### Modelo entidad-relación

Sirve para conversar sobre los datos y sus relaciones: usuarios y configuración, productos, clientes, facturas e ítems de factura. El diagrama disponible es conceptual. El esquema que ejecuta la aplicación se define en las migraciones de `api/database/migrations`; el diagrama no reemplaza esa fuente.

### Modelo de clases

Resume responsabilidades y relaciones del modelo orientado a objetos. Por ejemplo, los controladores reciben solicitudes y los modelos representan datos que Laravel consulta o guarda. Es una vista conceptual del diseño.

### Arquitectura

Ubica las piezas que trabajan juntas: navegador, frontend Vue, API Laravel, base MySQL y almacenamiento de archivos. En Docker, Nginx recibe el tráfico y deriva las llamadas de API al servicio Laravel. Android se conecta a la API por Internet como otro cliente.

### Componentes

Muestra los módulos principales y cómo se conectan. Conviene explicar el límite entre la interfaz (presentación), la API (reglas y validaciones) y la persistencia (base y archivos).

## Recorrido funcional para mostrar

1. Iniciar sesión en una instalación local de evaluación.
2. Abrir productos y explicar los datos de una ficha.
3. Mostrar clientes y su asociación con la cuenta propietaria.
4. Abrir facturas y explicar que una factura agrupa ítems y datos de emisión.
5. Mostrar el PDF o la exportación disponibles en la aplicación web, si se puede ejecutar correctamente.
6. Explicar que el panel obtiene sus indicadores desde la API.
7. Mostrar configuración de empresa y explicar el envío del logo.
8. Si se muestra Android, usar el APK del run 21 y una cuenta habilitada; recorrer el acceso, el panel, productos, clientes y facturas. Ese recorrido visual aún no está comprobado. El APK guardado en `releases/` es anterior al cambio de Turnstile; el actualizado se descarga desde [el run 21](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47349464056). Android no emite, edita ni elimina facturas; el registro lleva al formulario web.

La API también declara rutas de caja, cajeros, consultas de padrón, ARCA y dispositivos de cobro. Presentá solo los flujos que puedas ejecutar correctamente durante la defensa. La existencia de una ruta no demuestra que una integración externa esté configurada o aprobada.

## Fotos y archivos

Cuando se sube el logo desde la web, Laravel guarda el archivo bajo `api/storage/app/public/logos/`. Las imágenes de productos se guardan bajo `api/storage/app/public/products/`. MySQL conserva las rutas para que el sistema encuentre los archivos.

En Docker, esos archivos persisten en el volumen `api_storage`. Nginx lee el volumen para servirlos. Si se respalda solo MySQL, no se respaldan las imágenes; si se respaldan solo los archivos, no quedan las rutas y datos que los relacionan.

La app Android revisada no permite tomar, elegir ni subir fotos. El logo que aparece en Android es un recurso incluido en el APK, no una foto de usuario guardada en el dispositivo.

## Infraestructura en una frase

Docker Compose coordina MySQL, Laravel/PHP-FPM, Nginx y el proceso de tareas programadas. El frontend se compila con Node y queda servido por Nginx; no requiere un servidor Node permanente para atender usuarios en producción. La app Android es un cliente aparte y necesita conexión a la API.

## Preguntas que pueden hacer

**¿Qué pasa cuando se guarda un producto desde la web?**  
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
No. El código Android incluye consultas de panel, productos, clientes y facturas; no emite, edita ni elimina facturas, y el alta deriva al formulario web. El CI verificó el contrato de la API con datos ficticios; falta comprobar el acceso desde la pantalla móvil con Turnstile.

**¿Dónde guarda fotos Android?**  
En esta versión no tiene una función para cargar fotos. El logo de la app está empaquetado como recurso dentro del APK.

## Antes de exponer

- Prepará una base y un usuario de prueba locales; no uses credenciales de producción.
- Probá el recorrido que vas a mostrar y tené una alternativa si falla Internet o un servicio externo.
- Tené a mano los dos repositorios y los diagramas editables.
- Para instalar Android, descargá el APK actualizado del [run 21](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47349464056). El run incluye APK y reportes; la instalación y la prueba visual todavía no están registradas.
- Diferenciá lo implementado de lo que depende de configuración externa o validación pendiente.
