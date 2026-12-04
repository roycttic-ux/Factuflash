# Informe técnico de FactuFlash

**Responsable:** Ulises Roig  
**Correo institucional:** ulises.roig@davinci.edu.ar  
**Carrera:** Analista de Sistemas  
**Revisión del código:** 4 de diciembre de 2026  
**Alcance:** repositorio web/API y repositorio Android, evaluados por separado.

## 1. Propósito

FactuFlash busca ayudar a pequeños comercios a administrar productos, clientes, ventas y facturas. El sistema tiene una aplicación web con API y un cliente Android. La web y la app móvil están en repositorios distintos; Android consume la API web por Internet.

- **Web y API:** https://github.com/roycttic-ux/Factuflash
- **Android:** https://github.com/roycttic-ux/FactuFlashMovil
- **APK actualizado de evaluación:** [ejecución 22 de GitHub Actions](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559). En esa página se descarga el artefacto `apk-y-pruebas-factuflash-movil`.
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

La compilación local completó `assembleDebug`, `testDebugUnitTest` y `lintDebug`; algunas tareas de prueba estaban marcadas como `UP-TO-DATE`. El APK publicado es una compilación debug para Android 7.0 o superior, requiere Internet y no está firmado para distribución. No había teléfono ni emulador conectado, así que no hay una instalación ni prueba visual en dispositivo registrada. No es una versión de tienda.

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