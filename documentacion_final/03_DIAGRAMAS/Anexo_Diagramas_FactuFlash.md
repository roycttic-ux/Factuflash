# Anexo de diagramas — FactuFlash

**Proyecto:** sistema web de facturación con aplicación Android de consulta.  
**Alumno:** Ulises Roig — proyecto individual, Escuela Da Vinci.  
**Tecnologías comprobadas:** Vue 3 y TypeScript; API Laravel 12 con Sanctum; Android Java con Retrofit/Gson; MySQL 8.0 en Docker Compose.

## 1. Casos de uso

La web incluye acceso, panel, productos y stock, clientes, facturas, exportaciones, cajas, configuración y administración de usuarios según rol. El ajuste de precios por índice de inflación consulta ArgentinaDatos y requiere revisión y confirmación de la persona. Android permite consultar panel, productos, clientes y facturas. La app móvil no emite ni modifica facturas. ARCA/WSFE, Mercado Pago y el servicio de inflación se muestran como integraciones; la emisión fiscal productiva requiere validación externa.

Diagrama de casos de uso en Lucid: [abrir modelo editable](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt). Incluye usuario del comercio, administrador, usuario móvil, Mercado Pago y ARCA/WSFE. Android inicia sesión y consulta; no crea ni modifica facturas. El archivo `.drawio` local es una versión de trabajo aparte.

## 2. Modelo entidad-relación

El ER actual de Lucid se presenta en dos vistas para mantenerlo legible. La [vista de facturación](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt) muestra usuarios y roles, productos, destinatarios, facturas, renglones, pagos de factura y terminales. La [vista de configuración y envíos](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt) muestra usuarios, configuración del comercio, suscripciones, pagos de suscripción, envíos fiscales y facturas.

Los nombres de tablas y campos se conservan tal como aparecen en las migraciones; las descripciones están en español. El titular y el cajero se representan como filas de `users` con roles, y `invoices.recipient_id` es opcional. Estas dos vistas cubren tablas de negocio relevantes, no todas las tablas del framework.

Archivo local de referencia: `02_Entidad_Relacion_Desde_Cero_Verificado.drawio`; es una vista parcial y puede diferir de los dos archivos Lucid.

## 3. Modelo de clases

Muestra responsabilidades del dominio con nombres comprensibles para la exposición. Es un modelo de análisis y no debe interpretarse como listado literal de clases, propiedades y métodos de Laravel.

Archivo principal propuesto: `03_Clases_Desde_Cero_Verificado.drawio`.

## 4. Arquitectura

La web Vue y Android consumen la API REST de Laravel. En la configuración Docker revisada, Nginx recibe tráfico y comunica con PHP-FPM; MySQL 8.0 conserva datos. El volumen `api_storage` persiste los archivos públicos de Laravel y Nginx lo monta en lectura. Productos se guardan en `storage/app/public/products/`, logos en `storage/app/public/logos/`; las filas de base conservan rutas, no los binarios. Android no sube fotos y lleva el logo dentro de sus recursos. La configuración de certificados y la demo pública requieren validación antes de afirmar disponibilidad productiva.

Archivo principal propuesto: `04_Arquitectura_Corregida.drawio`.

## 5. Componentes

Se distinguen frontend web, app de consulta Android, endpoints/controladores/servicios de API, persistencia y servicios externos. El esquema es funcional; no sustituye un inventario de clases o paquetes exhaustivo.

Archivo principal propuesto: `05_Componentes_Corregido.drawio`.

## 6. Cronogramas

- `Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio`: reconstrucción estimada de seis meses, no historial certificado.
- `06_Cronograma_15_dias.drawio`: propuesta relativa de cierre.

## 7. Importación y edición

Los `.drawio` pueden abrirse en diagrams.net y cargarse a Lucidchart mediante la opción de importar. Después de importar, comprobar tamaño, textos, conectores y permisos de edición de la cuenta. Los enlaces Lucid del índice apuntan a documentos separados ya creados; cualquier diferencia con los archivos locales debe cotejarse antes de llamarlos equivalentes.
