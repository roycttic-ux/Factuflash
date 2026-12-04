# Informe técnico de FactuFlash

**Responsable:** Ulises Roig  
**Carrera:** Analista de Sistemas  
**Revisión del código web:** 4 de diciembre de 2026  
**Alcance:** repositorio web y API. Android es un proyecto separado y requiere una revisión propia.

## 1. Propósito

FactuFlash busca ayudar a pequeños comercios a administrar productos, clientes, ventas y facturas desde una aplicación web. El repositorio actual contiene una interfaz web, una API y servicios de persistencia. El alcance real se describe a partir de las rutas y controladores que están en el código; las funciones del proyecto Android se deben documentar por separado.

## 2. Funciones visibles en el código

| Área | Estado comprobado |
|---|---|
| Acceso y usuarios | La API ofrece registro, inicio y cierre de sesión. Las rutas privadas usan autenticación de Laravel Sanctum; no se verificó uso de JWT. |
| Productos | Hay operaciones para consultar, crear, editar y eliminar productos, manejar stock y detectar stock bajo. También admite imágenes y variantes. |
| Clientes | La API permite consultar, crear, editar y eliminar clientes. Incluye una consulta de padrón por CUIT. |
| Facturas | Hay rutas para crear, consultar y eliminar facturas, descargar su PDF y exportar información. La emisión fiscal autorizada ante ARCA requiere validación externa. |
| Panel y caja | Hay rutas de estadísticas del panel, cajeros y operaciones de caja. |
| Configuración | Se guardan datos de la empresa, configuración del catálogo, logo y parámetros de integraciones. |
| Cobros | El código incluye funciones de suscripción, Mercado Pago y dispositivos de punto de venta. La activación de cada proveedor requiere configuración y comprobación en su ambiente real. |

La existencia de una ruta o de una pantalla demuestra que el código contempla esa operación; no demuestra por sí sola que esté desplegada o que un servicio externo esté habilitado.

## 3. Precios y control de stock

Los productos guardan campos de costo, precio recomendado, impuestos y stock. El controlador incluye una operación para aplicar un porcentaje de ajuste por inflación. Esto no debe describirse como actualización automática desde una cotización externa sin verificar ese recorrido en la interfaz y en el servicio correspondiente.

El código contempla stock bajo y operaciones relacionadas con facturas. No se afirma que exista una bitácora completa de movimientos de inventario si no se encuentra un registro de auditoría que la respalde.

## 4. Facturación fiscal y servicios externos

La API contiene configuración de ARCA, generación de CSR y carga de certificados. Sin embargo, el archivo `api/ARCA_VALIDACION_PENDIENTE.md` aclara que las pruebas sustituyen los servicios fiscales por simulaciones y que todavía falta emitir y consultar comprobantes reales autorizados.

Por lo tanto, en la defensa se debe presentar la integración como **pendiente de validación con credenciales, CUIT y punto de venta autorizados**. No se afirma que FactuFlash haya emitido comprobantes reales ante ARCA.

El repositorio también contiene funcionalidades de pagos e integraciones. Su disponibilidad efectiva depende de las credenciales y pruebas de cada proveedor.

## 5. Arquitectura y tecnologías

- **Interfaz web:** Vue 3, TypeScript, Vite y Axios.
- **API:** Laravel 12 y PHP 8.2.
- **Autenticación de API:** tokens de Laravel Sanctum.
- **Persistencia:** MySQL 8 en la composición Docker; las tablas usan el prefijo `fy_`.
- **Servidor de entrada:** Nginx.
- **Ejecución del backend:** PHP-FPM.
- **Tareas programadas:** servicio `scheduler` definido en Docker Compose.

El navegador se comunica con la aplicación Vue. Vue envía solicitudes a la API, Laravel autentica y valida cada operación, y los datos estructurados se guardan en MySQL. Las rutas de la API están en `api/routes/api.php`; el esquema se define en las migraciones de `api/database/migrations`.

El archivo `base_de_datos.sql` es una exportación anterior y no contiene las migraciones más recientes. Para preparar la versión actual se deben usar las migraciones vigentes del repositorio.

## 6. Almacenamiento de imágenes

Las imágenes no se guardan dentro de las tablas MySQL. El backend guarda archivos en el disco público de Laravel y conserva sus rutas en los registros:

- **Logo de empresa:** `api/storage/app/public/logos/`
- **Imágenes de productos:** `api/storage/app/public/products/`

En Docker, el almacenamiento se conserva en el volumen `api_storage`. Nginx lo monta en modo lectura y publica las imágenes por las rutas configuradas en `docker/nginx/conf.d/default.conf`. Las fotos guardadas temporalmente en Android no se describen aquí porque deben verificarse en el código móvil.

## 7. Infraestructura y estado del despliegue

El archivo `docker-compose.yml` define MySQL, la API, Nginx y el servicio programador. Los volúmenes `db_data` y `api_storage` separan la persistencia de la base y la de los archivos.

No se encontraron datos comprobables sobre CPU, memoria, almacenamiento o ancho de banda del servidor. GitHub no muestra despliegues registrados. Las ejecuciones de Actions n.º 12 y n.º 14 a 16 fallaron en la transferencia SCP porque no pudieron autenticarse con el servidor; el paso posterior de instalación y compilación quedó omitido. Por eso, no se afirma que el sistema esté funcionando en producción.

Docker Compose conserva los datos de MySQL en `db_data` y los archivos subidos en `api_storage`. Nginx está configurado para HTTPS y espera certificados vigentes en `/etc/letsencrypt/live/factuflash.com.ar/`, montados desde el servidor. Esta revisión no comprobó que esos certificados estén instalados. Tampoco confirma una política diaria de copias de seguridad ni protección anti-DDoS.

## 8. Seguridad y límites de esta revisión

Las rutas privadas usan `auth:sanctum`; varias operaciones filtran datos por el usuario titular del sistema. Los modelos ocultan tokens de integración en sus respuestas JSON. Estas medidas se describen según el código disponible y no reemplazan una auditoría de seguridad completa.

No se presenta una medición de latencia ni una prueba de concurrencia. Tampoco se afirma cifrado integral de datos sensibles sin evidencia de su implementación para cada campo.

## 9. Qué falta validar para la entrega

1. Contrastar esta documentación punto por punto con la lista oficial de entregables.
2. Revisar el repositorio Android por separado: funciones, consumo de API, permisos, fotos locales y APK.
3. Probar los recorridos principales en una instalación local con datos ficticios.
4. Validar ARCA y cada proveedor de pagos en su ambiente autorizado, si forman parte de la demostración.
5. Configurar acceso SSH del servidor si se requiere despliegue y comprobar el resultado.
6. Exportar el informe final y revisar visualmente sus páginas.

## 10. Cierre

El repositorio web contiene una base funcional para administrar productos, clientes, facturas y configuración. Hay integraciones y despliegue que dependen de credenciales y validaciones externas. Esta descripción separa lo que está implementado en el código de lo que todavía no se comprobó en un entorno real.
