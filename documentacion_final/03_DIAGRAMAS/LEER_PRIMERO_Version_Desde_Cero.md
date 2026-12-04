# Diagramas de FactuFlash — guía de archivos

La lista de entregables pide casos de uso, DER, clases, arquitectura, componentes y Gantt; además pide prototipos, interfaces entre sistemas y clases de diseño. La matriz en `../02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md` indica el estado de cada uno.

## Archivos locales para continuar editando

1. `01_Casos_de_Uso_Desde_Cero.drawio` — casos de uso de web y móvil.
2. `02_Entidad_Relacion_Desde_Cero_Verificado.drawio` — núcleo ER parcial alineado con migraciones principales; no incluye tablas accesorias y no es el esquema físico completo.
3. `03_Clases_Desde_Cero_Verificado.drawio` — clases conceptuales del dominio.
4. `04_Arquitectura_Corregida.drawio` — web, Android, API, terceros y persistencia; revisar TLS antes de presentarlo como producción.
5. `05_Componentes_Corregido.drawio` — módulos principales.
6. `06_Diagrama_Clases_Diseno_API.drawio` — operaciones públicas de controladores y relaciones Eloquent verificadas.
7. `Prototipo_Interfaz_Web.drawio` y `Prototipo_Interfaz_Android.drawio` — wireframes; no son capturas ni una aprobación visual.
8. `Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio` — reconstrucción aproximada de seis meses, no historial certificado.
9. `06_Cronograma_15_dias.drawio` — planificación relativa de cierre.

Los `.drawio` se abren en diagrams.net y se pueden importar a Lucidchart. Los cinco enlaces de documentos Lucid existentes están en `README_Lucid.md`; son archivos independientes y deben revisarse contra las variantes locales antes de tratarlos como la misma versión.

## Hechos usados

- Web: Vue 3, TypeScript y Vite.
- API: Laravel 12, PHP y Sanctum.
- Android: Java, Retrofit y Gson; consultas de panel, productos, clientes y facturas.
- Infraestructura local: Docker Compose con Nginx, PHP-FPM y MySQL 8.0; volúmenes `db_data` y `api_storage`.
- Fotos web: `storage/app/public/products/`; logos: `storage/app/public/logos/`. Android no carga fotos.
- ARCA, Mercado Pago e índice/padrón son integraciones presentes en el código; no se atribuye validación productiva sin evidencia.
