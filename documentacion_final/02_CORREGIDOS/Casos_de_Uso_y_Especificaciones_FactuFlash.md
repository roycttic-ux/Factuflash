# Casos de uso — FactuFlash

**Versión:** borrador funcional basado en las funciones identificadas en el sistema web/API y la app Android.  
**Alcance:** describe el comportamiento disponible; la validación fiscal productiva de ARCA sigue pendiente. El [diagrama UML editable](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt) resume estos casos y los actores externos.

## Actores

- **Usuario del comercio:** utiliza las funciones de gestión habilitadas para su cuenta.
- **Administrador:** administra usuarios, suscripciones y configuraciones de administración.
- **ARCA/WSFE:** servicio externo para operaciones fiscales integradas.
- **Mercado Pago:** servicio externo de cobro de suscripciones.
- **ArgentinaDatos:** servicio externo consultado desde la interfaz web para obtener el índice de inflación; el usuario revisa y confirma el ajuste.

## Especificaciones

| ID | Caso de uso | Actor principal | Precondición | Flujo principal | Excepción / alternativa | Resultado esperado |
|---|---|---|---|---|---|---|
| CU-01 | Iniciar sesión | Usuario del comercio | Cuenta registrada y activa | Ingresa credenciales; el sistema valida; abre la sesión y muestra el panel | Si los datos no son válidos, informa el error y no habilita la sesión | Sesión autenticada |
| CU-02 | Consultar panel | Usuario del comercio | Sesión iniciada | Abre el panel; la API recupera indicadores de la cuenta | Si no hay datos, muestra valores vacíos o un mensaje de estado | Resumen de actividad visible |
| CU-03 | Gestionar productos y stock | Usuario del comercio | Sesión iniciada | Crea, consulta, modifica o elimina productos y revisa stock bajo | Valida campos; informa errores de datos o de API | Catálogo actualizado |
| CU-04 | Aplicar ajuste por inflación | Usuario del comercio | Sesión iniciada; productos disponibles; servicio externo responde | Consulta el índice; revisa el porcentaje y el resumen; confirma; el sistema aplica el ajuste | Si el servicio falla o el usuario cancela, no se confirma el ajuste | Ajuste aplicado solo tras confirmación |
| CU-05 | Gestionar clientes | Usuario del comercio | Sesión iniciada | Crea, consulta, modifica o elimina clientes; puede consultar datos del padrón cuando corresponda | Informa errores de validación o indisponibilidad del servicio externo | Registro del cliente actualizado |
| CU-06 | Crear factura en el sistema | Usuario del comercio | Sesión iniciada; cliente y renglones válidos | Selecciona cliente y productos; completa cantidades/datos; solicita guardar; la API valida y registra | Ante datos inválidos, informa el error y no guarda | Factura registrada para consulta |
| CU-07 | Consultar/descargar factura | Usuario del comercio | Factura registrada | Busca la factura; abre el detalle; solicita PDF | Si no existe o falla la generación, informa el estado | Detalle o PDF correspondiente disponibles |
| CU-08 | Exportar información | Usuario del comercio | Datos disponibles y filtros seleccionados | Solicita exportación Excel o ZIP | Si el conjunto está vacío o falla el proceso, informa el resultado | Archivo de exportación generado |
| CU-09 | Consultar información desde Android | Usuario de la app | APK instalada; API disponible; sesión válida | Inicia sesión y consulta panel, productos, clientes y facturas | Sin conexión o ante error API, informa el estado y permite reintentar | Datos de consulta visibles en el móvil |
| CU-10 | Administrar caja/configuración | Usuario habilitado | Sesión iniciada y permisos correspondientes | Consulta o actualiza las opciones disponibles | Si carece de permisos, la operación se rechaza | Configuración guardada o error explicado |
| CU-11 | Gestionar suscripción | Usuario o administrador según permisos | Cuenta y plan disponibles | Consulta el plan; inicia o revisa el flujo de suscripción/cobro | Mercado Pago puede rechazar o dejar pendiente el pago; el sistema debe reflejar el estado | Estado de suscripción visible |
| CU-12 | Configurar integración fiscal | Administrador/usuario habilitado | Credenciales y permisos requeridos disponibles | Configura los datos de integración; ejecuta la validación disponible | Credenciales inválidas, servicio no disponible o rechazo fiscal se informan | Configuración/resultado registrados |
| CU-13 | Administrar usuarios | Administrador (`role=admin`) | Sesión autenticada con rol administrador | Consulta la lista de usuarios; puede eliminar una cuenta que no sea la propia o activar una suscripción mensual/anual | El sistema rechaza a otros roles, una cuenta inexistente, la eliminación de la cuenta propia o un plan inválido | Lista actualizada, usuario eliminado o suscripción activada |

## Límites que deben conservarse en la defensa

1. La aplicación Android permite consultar panel, productos, clientes y facturas. No se documenta como canal para emitir, editar o eliminar facturas.
2. “Crear factura en el sistema” no equivale por sí solo a confirmar su autorización fiscal ante ARCA.
3. La documentación del proyecto indica que las pruebas automatizadas de WSFE usan simulaciones; falta evidenciar una validación productiva real.
4. En el ajuste por inflación el usuario confirma el cambio; no se debe describir como conversión automática de moneda.

## Pendiente de completar

- Asociar los casos con los nombres exactos de pantallas, permisos y mensajes observados en la versión final.
- Agregar capturas/evidencias por caso y resultados de ejecución en `03_DIAGRAMAS/Casos_de_Prueba_FactuFlash.md`.
- Las rutas administrativas están en [`api/routes/api.php`](https://github.com/roycttic-ux/Factuflash/blob/main/api/routes/api.php) y la lógica en [`AdminController.php`](https://github.com/roycttic-ux/Factuflash/blob/main/api/app/Http/Controllers/Api/V1/AdminController.php); comprobar en una sesión qué opciones muestra la interfaz antes de exponerlas como pantallas.
- Revisar con el tutor si pide formato UML extendido (incluyendo flujos alternativos completos).
