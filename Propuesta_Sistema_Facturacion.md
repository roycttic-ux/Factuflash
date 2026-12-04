# Informe técnico de FactuFlash

**Responsable:** Ulises Roig  
**Correo institucional:** ulises.roig@davinci.edu.ar  
**Carrera:** Analista de Sistemas  
**Revisión del código:** 4 de diciembre de 2026  
**Alcance:** repositorio web/API y repositorio Android, evaluados por separado.

## 1. Propósito

FactuFlash busca ayudar a pequeños comercios a administrar productos, clientes, ventas y facturas. El sistema tiene una aplicación web con API y un cliente Android. La web y el app móvil están en repositorios distintos; Android consume la API web por Internet.

- **Web y API:** https://github.com/roycttic-ux/Factuflash
- **Android:** https://github.com/roycttic-ux/FactuFlashMovil
- **Antecedente histórico:** [IIulixesII/Tp_Facturacion](https://github.com/IIulixesII/Tp_Facturacion), un trabajo PHP anterior sobre facturación eléctrica; no es la misma implementación que la versión actual.
- **APK actualizado de evaluación:** artefacto `apk-y-pruebas-factuflash-movil` de la [ejecución 24 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406), disponible hasta el 3 de enero de 2027.
- **APK anterior:** [descarga de la versión debug publicada](https://github.com/roycttic-ux/FactuFlashMovil/releases/tag/debug-2026-12-04). No incluye el cambio de compatibilidad con Turnstile.

## 2. Funciones visibles en el código web

| Área | Estado comprobado |
|---|---|
| Acceso y usuarios | La API ofrece registro, inicio y cierre de sesión. Las rutas privadas usan autenticación de Laravel Sanctum; no se verificó uso de JWT. |
| Productos | Hay operaciones para consultar, crear, editar y eliminar productos, manejar stock y detectar stock bajo. También admite imágenes y variantes. |
| Clientes | La API permite consultar, crear, editar y eliminar clientes. Incluye una consulta de padrón por CUIT. |
| Facturas | Hay rutas para crear, consultar y eliminar facturas, descargar su PDF y exportar información. La emisión fiscal autorizada ante ARCA requiere validación externa. |
| Panel y caja | Hay rutas de estadísticas del panel, cajeros y operaciones de caja. |
| Configuración | Se guardan datos de la empresa, configuración del catálogo, logo y parámetros de integraciones. |
| Cobros | El código incluye funciones de suscripción, Mercado Pago y dispositivos de punto de venta. La activación de cada proveedor requiere configuración y comprobación en su ambiente real. |

La existencia de una ruta o pantalla demuestra que el código contempla esa operación; no demuestra por sí sola que esté desplegada o que un servicio externo esté habilitado.

## 3. Funciones revisadas en Android

La aplicación está desarrollada en Java. Permite iniciar sesión y consultar el panel, los productos, los clientes y las facturas de una cuenta existente a través de la API REST. El registro deriva al formulario web. En la versión revisada, Android no emite, edita ni elimina facturas.

El cliente Android no permite tomar, seleccionar, guardar ni subir fotos de productos. El logo ubicado en `app/src/main/res/drawable/logo.png` es un recurso gráfico incluido dentro del APK, no una foto de usuario.

La ejecución 24 de GitHub Actions en `main` completó compilación, pruebas unitarias, revisión estática, recorrido de API con base temporal y datos ficticios, y una prueba instrumentada de la interfaz en emulador Android. No usó el servidor productivo ni una cuenta real. El APK actual es una compilación de depuración para Android 7.0 o superior, requiere Internet y no está firmado para distribución. La instalación en teléfono físico queda pendiente; no es una versión de tienda.

## 4. Precios y control de stock

Los productos guardan campos de costo, precio recomendado, impuestos y stock. El controlador incluye una operación para aplicar un porcentaje de ajuste por inflación. Esto no debe describirse como actualización automática desde una cotización externa sin verificar ese recorrido en la interfaz y en el servicio correspondiente.

El código contempla stock bajo y operaciones relacionadas con facturas. No se afirma que exista una bitácora completa de movimientos de inventario si no se encuentra un registro de auditoría que la respalde.

## 5. Facturación fiscal y servicios externos

La API contiene configuración de ARCA, generación de CSR y carga de certificados. Sin embargo, el archivo `api/ARCA_VALIDACION_PENDIENTE.md` aclara que las pruebas sustituyen los servicios fiscales por simulaciones y que todavía falta emitir y consultar comprobantes reales autorizados.

Por lo tanto, en la defensa se debe presentar la integración como **pendiente de validación con credenciales, CUIT y punto de venta autorizados**. No se afirma que FactuFlash haya emitido comprobantes reales ante ARCA.

El repositorio también contiene funcionalidades de pagos e integraciones. Su disponibilidad efectiva depende de las credenciales y pruebas de cada proveedor.

## 6. Arquitectura y tecnologías

- **Interfaz web:** Vue 3, TypeScript, Vite y Axios.
- **API:** Laravel 12 y PHP 8.2.
- **Autenticación de API:** tokens de Laravel Sanctum.
- **Persistencia:** MySQL 8 en la composición Docker; las tablas usan el prefijo `fy_`.
- **Servidor de entrada:** Nginx.
- **Ejecución del backend:** PHP-FPM.
- **Tareas programadas:** servicio `scheduler` definido en Docker Compose.
- **Aplicación móvil:** Android nativo en Java; consume la API mediante Internet.

El navegador se comunica con la aplicación Vue. Vue envía solicitudes a la API, Laravel autentica y valida cada operación, y los datos estructurados se guardan en MySQL. Las rutas de la API están en `api/routes/api.php`; el esquema se define en las migraciones de `api/database/migrations`.

El archivo `base_de_datos.sql` es una exportación anterior y no contiene las migraciones más recientes. Para preparar la versión actual se deben usar las migraciones vigentes del repositorio.

## 7. Almacenamiento de imágenes

Las imágenes web no se guardan dentro de las tablas MySQL. El backend guarda archivos en el disco público de Laravel y conserva sus rutas en los registros:

- **Logo de empresa:** `api/storage/app/public/logos/`
- **Imágenes de productos:** `api/storage/app/public/products/`

En Docker, el almacenamiento se conserva en el volumen `api_storage`. Nginx lo monta en modo lectura y publica las imágenes por las rutas configuradas en el proyecto. La app Android revisada no ofrece un flujo para subir fotos. Su logo viene empaquetado como recurso gráfico en el APK.

## 8. Infraestructura y estado del despliegue

El archivo `docker-compose.yml` define MySQL, la API, Nginx y el servicio programador. Los volúmenes `db_data` y `api_storage` separan la persistencia de la base y la de los archivos.

La configuración contempla HTTPS y certificados que deben proveerse en el servidor; no se comprobó su disponibilidad. La ejecución 32 del despliegue falló en SCP por falta de credenciales SSH, por lo que no confirma una publicación web. La URL de API configurada en Android tampoco prueba por sí sola que el servidor responda. No se afirma que FactuFlash funcione actualmente en producción.

No se encontraron datos comprobables sobre CPU, memoria, almacenamiento o ancho de banda del servidor. Tampoco se verificó una política de copias de seguridad, protección anti-DDoS ni recuperación automática de la base de datos.

## 9. Seguridad y límites de esta revisión

Las rutas privadas usan `auth:sanctum`; varias operaciones filtran datos por el usuario titular del sistema. Los modelos ocultan tokens de integración en sus respuestas JSON. Estas medidas se describen según el código disponible y no reemplazan una auditoría de seguridad completa.

No se presenta una medición de latencia ni una prueba de concurrencia. Tampoco se afirma cifrado integral de datos sensibles sin evidencia de su implementación para cada campo.

## 10. Qué falta validar para la entrega

1. Cotejar esta documentación punto por punto con la lista oficial de entregables.
2. Revisar visualmente el PDF generado por el flujo [Generar informe PDF](.github/workflows/generar-pdf.yml) antes de entregarlo.
3. Instalar el APK en un teléfono físico y registrar el recorrido si la evaluación lo requiere; CI ya recorrió la interfaz en emulador.
4. Probar manualmente los recorridos web y Android que se mostrarán, usando cuentas temporales locales o autorizadas.
5. Validar ARCA y cada proveedor de pagos en su ambiente autorizado solo si forman parte de la demostración.
6. Verificar la configuración de despliegue y obtener evidencia de una publicación web exitosa.
7. Explicar el cronograma con las fechas y la falta de evidencia que se documentan en [Cronograma y antecedentes](documentacion_final/05_Cronograma_y_Antecedentes.md).

## 11. Cierre

FactuFlash tiene una aplicación web con API y un cliente Android en repositorios diferentes. La web permite administrar productos, clientes, facturas y configuración; el Android revisado permite consultar información de la cuenta. Hay integraciones y despliegue que dependen de credenciales y validaciones externas. Esta descripción separa lo que está implementado en el código de lo que todavía no se comprobó en un entorno real.
