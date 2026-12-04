# SCAMPER — revisión de la propuesta FactuFlash

El material original ya contiene un ejercicio SCAMPER. Esta versión conserva sus ideas y compara cada una con el estado actual del software para que la exposición no confunda propuesta y desarrollo.

| Acción | Idea registrada en el trabajo | Relación con el sistema actual | Estado para presentar |
|---|---|---|---|
| Sustituir | Reemplazar tareas manuales de facturación por un sistema digital. | La web tiene flujo de facturas y administración; la validación productiva de ARCA no está demostrada. | Parte implementada; no afirmar automatización fiscal aprobada sin evidencia. |
| Combinar | Unir facturación, ventas e inventario/stock. | El backend incluye facturas, productos y stock; la app Android permite consultas. | Parcialmente implementado y verificable con datos de prueba. |
| Adaptar | Considerar necesidades y reglas del contexto argentino. | El proyecto incorpora campos y una integración ARCA/WSFE. | Integración en el código; homologación/productivo deben comprobarse por separado. |
| Modificar / magnificar / minimizar | Reportes, alertas de stock, recordatorios fiscales e interfaz sencilla. | Hay panel, consulta de stock y alertas/configuración identificadas; los recordatorios fiscales no se encontraron como función. | Separar lo implementado de las propuestas; revisar cada pantalla en la demo. |
| Proponer otros usos | Usar datos de ventas para análisis y control de inventario. | El panel y exportaciones cubren parte de esa idea. | Disponible en web según código; la utilidad requiere datos y prueba. |
| Eliminar | Evitar carga doble y errores de tareas repetitivas. | El sistema centraliza parte de los registros, pero no hay medición comparativa de errores o tiempo. | Objetivo de diseño, no beneficio medido. |
| Reordenar / revertir | Registrar una venta y generar la factura a partir de ella. | El flujo se inicia desde la interfaz de facturas; no se comprobó que se genere desde una venta integrada. | Propuesta pendiente de verificar/implementar. |

## Conclusión

SCAMPER ayudó a ampliar la idea más allá de emitir facturas. Para la defensa conviene mostrarlo como método de ideación: algunas ideas se materializaron en el alcance web, otras siguen siendo propuestas. No se deben atribuir al sistema recordatorios de obligaciones, conciliación automática ni emisión desde Android si no están implementados.
