# Casos de prueba — FactuFlash

**Propósito:** registrar pruebas manuales del sistema web y la app Android. Completar `Resultado obtenido`, `Evidencia` y `Estado` después de ejecutar cada caso en un entorno identificado. No se cargaron resultados ficticios.

| ID | Módulo | Precondición | Pasos resumidos | Resultado esperado | Resultado obtenido | Evidencia | Estado |
|---|---|---|---|---|---|---|---|
| CP-01 | Acceso web | Usuario de prueba existente | Iniciar sesión con credenciales válidas | Acceso autorizado y apertura del panel | Pendiente de ejecución | Pendiente | Pendiente |
| CP-02 | Acceso web | Sin sesión autenticada | Abrir una ruta privada directamente | Redirección al acceso o respuesta no autorizada | Pendiente de ejecución | Pendiente | Pendiente |
| CP-03 | Productos | Usuario autenticado | Crear producto válido; volver a listarlo | Producto guardado y visible con los datos ingresados | Pendiente de ejecución | Pendiente | Pendiente |
| CP-04 | Stock | Producto existente | Cambiar el stock y guardar | La existencia actualizada se refleja en el listado | Pendiente de ejecución | Pendiente | Pendiente |
| CP-05 | Clientes | Usuario autenticado | Crear cliente con datos válidos y consultar el padrón si corresponde | Cliente guardado; consulta externa muestra respuesta o error controlado | Pendiente de ejecución | Pendiente | Pendiente |
| CP-06 | Facturación | Cliente y productos cargados | Crear una factura con renglones válidos | Se registra la factura y su total coincide con el detalle | Pendiente de ejecución | Pendiente | Pendiente |
| CP-07 | Factura PDF | Factura existente | Descargar el PDF de la factura | El archivo se descarga y corresponde a la factura seleccionada | Pendiente de ejecución | Pendiente | Pendiente |
| CP-08 | Exportación | Datos de facturación existentes | Solicitar exportación Excel y ZIP | Se genera el archivo con datos del período/filtro seleccionado | Pendiente de ejecución | Pendiente | Pendiente |
| CP-09 | Panel | Usuario con información cargada | Abrir el panel de indicadores | Los indicadores cargan o informan un estado vacío sin romper la pantalla | Pendiente de ejecución | Pendiente | Pendiente |
| CP-10 | Inflación | Productos existentes; servicio externo accesible | Consultar porcentaje, revisar resumen y confirmar ajuste | El ajuste se aplica solo tras confirmación; verificar el valor resultante | Pendiente de ejecución | Pendiente | Pendiente |
| CP-11 | Android | API disponible y usuario válido | Iniciar sesión y consultar panel, productos, clientes y facturas | La app muestra datos de la cuenta; el caso no prueba emisión desde Android | **Automatizada en emulador CI:** completada en ejecución 24 con API local y datos ficticios. Falta teléfono físico y prueba con servidor real. | [Ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) | Parcial |
| CP-12 | Suscripción | Usuario y plan de prueba disponibles | Iniciar flujo de suscripción/pago en entorno de prueba | Se informa el estado resultante y no se duplica la suscripción | Pendiente de ejecución | Pendiente | Pendiente |
| CP-13 | ARCA | Certificados y entorno de homologación configurados | Ejecutar validación de comprobante en homologación | Se conserva respuesta de ARCA y se maneja correctamente rechazo/aceptación | Pendiente de ejecución | Pendiente | Pendiente |
| CP-14 | ARCA producción | Aprobación y credenciales productivas disponibles | Validar un comprobante real según el procedimiento autorizado | Evidencia de autorización fiscal productiva | Pendiente; no afirmar aprobado sin evidencia | Pendiente | Pendiente |

## Datos de ejecución a completar

- Versión o commit evaluado:
- Entorno (local, homologación, producción):
- Fecha y responsable de prueba:
- Dispositivo y versión Android para CP-11:
- Datos de prueba usados (sin incluir contraseñas ni tokens):
- Incidencias detectadas y correcciones:

## Notas

- CP-13 en homologación no reemplaza CP-14 en producción.
- La app Android es de consulta; no se le atribuye creación, edición o eliminación de facturas.
- No adjuntar credenciales, claves privadas ni certificados al informe.
