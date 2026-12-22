# Anexo — Rol de cajero en FactuFlash

## Alcance

El cajero es un usuario dependiente del titular (`owner_id`) y se asigna a una caja mediante `cash_register_name`. Su permiso operativo se limita a cobrar ventas en esa caja con los productos y clientes ya cargados. La operación conserva quién registró el cobro mediante `cashier_id`.

El cajero no administra productos, clientes, precios, stock, usuarios, cajas, suscripciones ni la configuración fiscal de ARCA. Si el flujo de cobro emite un comprobante electrónico, utiliza la configuración de ARCA del titular; la emisión requiere que el certificado y el punto de venta estén habilitados.

## Modelo de datos

No se necesita una tabla exclusiva para cajeros. El rol se representa en `fy_users.role = cashier`; la relación con el titular se guarda en `owner_id` y el nombre de la caja asignada en `cash_register_name`. `fy_invoices.cashier_id` registra el usuario que realizó el cobro.

## Diagramas y casos de prueba

El índice con los diagramas actualizados está en Drive: [Índice de diagramas — FactuFlash](https://docs.google.com/document/d/16Rj-MgS4duYQhFo6x_OInj-txIFEcT-XPKl4eUUhJwI/edit).

Los casos de prueba están en [Casos de prueba — Rol Cajero FactuFlash](https://docs.google.com/document/d/11OgdssNToy3_GJV0D72vtJbBmuMh4VMoO4czjBnVIng/edit). Incluyen habilitación, acceso, cobro, atribución a la caja, restricciones de administración y aislamiento de ventas.

## Estado de implementación y verificación

Los cambios de autorización descritos están preparados en el código local. Todavía se deben desplegar en el VPS y ejecutar los casos de prueba en ese entorno. La cuenta de prueba debe habilitarse desde “Habilitar Cajero”; el usuario y la caja indicados en una ficha no prueban por sí solos que la cuenta esté activa.

No se incluyen credenciales ni CUIT en este anexo. Las credenciales de prueba se conservan en un documento privado separado. Los CUIT no se agregan hasta recuperar la lista de la fuente original.
