# Requisitos del sistema FactuFlash

**Versión de trabajo:** 4 de diciembre de 2026. Esta especificación distingue la web de Android. Los requisitos describen el alcance revisado; los marcados como «por validar» requieren una prueba antes de darlos por aceptados.

## Requisitos funcionales — web

| ID | Requisito | Estado de evidencia |
|---|---|---|
| RF-W01 | Permitir iniciar y cerrar sesión. | Implementado en las vistas y API revisadas. |
| RF-W02 | Mostrar un panel con indicadores de facturación, productos y stock. | Implementado; los datos dependen de la cuenta y la API. |
| RF-W03 | Consultar y administrar productos, precios, stock, categorías e imágenes. | Implementado en la interfaz/API web. |
| RF-W04 | Consultar y administrar clientes y sus datos fiscales. | Implementado en la interfaz/API web. |
| RF-W05 | Crear, consultar y listar facturas desde la web. | Existe en la interfaz/API. La autorización fiscal debe distinguirse de la generación de PDF. |
| RF-W06 | Consultar el detalle y descargar la representación PDF de una factura. | La ruta y función están en el código; falta adjuntar una ejecución de prueba actual. |
| RF-W07 | Consultar reportes y exportar datos disponibles. | Funcionalidad visible en el código; probar con datos y registrar evidencia. |
| RF-W08 | Administrar configuración comercial, empleados/cajas y catálogo según permisos. | Existe en el menú y API; confirmar permisos por rol en la prueba de aceptación. |
| RF-W09 | Consultar el estado del plan/suscripción y abrir el flujo de pago configurado. | Hay módulos implementados; la integración productiva no se declara comprobada. |
| RF-W10 | Ajustar precios por inflación únicamente después de revisar y confirmar la propuesta. | Flujo documentado en el código y la interfaz; registrar el resultado de prueba. |
| RF-W11 | Cargar logo comercial e imágenes de producto. | API almacena los archivos en el disco público de Laravel y la base conserva las rutas. |
| RF-W12 | Emitir comprobantes fiscales mediante ARCA/WSFE cuando haya credenciales y configuración válidas. | La integración está en el proyecto; no se aporta evidencia de emisión real aprobada. |

## Requisitos funcionales — Android

| ID | Requisito | Estado de evidencia |
|---|---|---|
| RF-A01 | Iniciar sesión contra la API con una cuenta habilitada. | Implementado; falta validarlo en un dispositivo en esta entrega. |
| RF-A02 | Abrir un registro web seguro desde la app. | Implementado mediante navegador externo. |
| RF-A03 | Consultar indicadores del panel. | Implementado contra la API. |
| RF-A04 | Consultar listados de productos, clientes y facturas. | Implementado contra la API. |
| RF-A05 | Actualizar la consulta del panel. | Implementado. |
| RF-A06 | Cerrar sesión y volver al acceso. | Implementado contra el endpoint de salida. |
| RF-A07 | Emitir, editar o eliminar facturas desde el móvil. | Fuera del alcance de la versión revisada. |
| RF-A08 | Tomar, elegir o subir fotos de productos desde el móvil. | No implementado en la versión revisada. |

## Requisitos no funcionales — aplicables a web

| ID | Requisito | Criterio de aceptación | Evidencia actual |
|---|---|---|---|
| RNF-W01 | Seguridad de acceso | La API exige autenticación para operaciones privadas y autorización según perfil. | Laravel Sanctum y middleware presentes; falta matriz de pruebas por rol. |
| RNF-W02 | Protección de credenciales | Secretos, claves privadas y cuentas reales no se publican en Git ni en el informe. | `.gitignore` excluye entornos y certificados; revisar antes de cada publicación. |
| RNF-W03 | Disponibilidad de datos | Persistir MySQL y archivos de usuario entre reinicios de contenedores. | Docker declara volúmenes `db_data` y `api_storage`; no hay restauración comprobada. |
| RNF-W04 | Comunicación de producción | Publicar la web y la API mediante HTTPS con certificados válidos. | La configuración declara puerto 443; hay discrepancias de certificado/despliegue por revisar. |
| RNF-W05 | Usabilidad | Navegación y mensajes en español, con errores y estados vacíos comprensibles. | Revisar etiquetas y ejecutar recorrido de usuario antes de presentar. |
| RNF-W06 | Compatibilidad | Utilizar navegadores actuales compatibles con Vue 3 y la resolución de escritorio/móvil. | Requiere una prueba de interfaz en los equipos elegidos para la defensa. |

## Requisitos no funcionales — aplicables a Android

| ID | Requisito | Criterio de aceptación | Evidencia actual |
|---|---|---|---|
| RNF-A01 | Compatibilidad mínima | Instalar en Android 7.0 o superior (minSdk 24). | Configuración Android verificada. |
| RNF-A02 | Conectividad segura | En producción, enviar datos por HTTPS; HTTP solo se habilita para depuración local. | Manifest y configuración debug revisados. |
| RNF-A03 | Persistencia de sesión | Mantener el token en preferencias privadas y eliminarlo al cerrar sesión/expirar. | Código revisado; falta prueba en dispositivo. |
| RNF-A04 | Manejo de fallos | Informar errores de red, validación y sesión vencida sin cerrar inesperadamente. | Hay manejo implementado; falta prueba de aceptación. |
| RNF-A05 | Privacidad de imágenes | No solicitar permisos de cámara/galería si no existe una función de fotos. | Manifest no declara esos permisos. |
| RNF-A06 | Instalación de prueba | Entregar un APK de depuración compilado desde el proyecto. | APK de depuración publicado para evaluación; falta instalarlo y probarlo en un teléfono. |

## Límites de esta especificación

Los requisitos funcionales describen funciones que aparecen en el código, no una garantía de que todos los recorridos estén libres de errores. Las propiedades no funcionales incluyen criterios pendientes de validación; no deben citarse como resultados de pruebas ya aprobadas.
