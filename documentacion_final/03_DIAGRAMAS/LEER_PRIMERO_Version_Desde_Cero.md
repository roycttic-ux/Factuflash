# Diagramas de FactuFlash — guía de archivos

La lista de entregables pide casos de uso, DER, clases, arquitectura, componentes y Gantt; además pide prototipos, interfaces entre sistemas y clases de diseño. La matriz en `../02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md` indica el estado de cada uno.

## Archivos locales para continuar editando

1. `01_Casos_de_Uso_Desde_Cero.drawio` — casos de uso de web y móvil.
2. `02_Entidad_Relacion_Desde_Cero_Verificado.drawio` — modelo ER parcial editable local. Para la vista Lucid actual, usar [ER de facturación](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt) y [ER de configuración y envíos](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt), creados desde las migraciones revisadas.
3. `03_Clases_Desde_Cero_Verificado.drawio` — clases conceptuales del dominio.
4. `04_Arquitectura_Corregida.drawio` — web, Android, API, terceros y persistencia; revisar TLS antes de presentarlo como producción.
5. `05_Componentes_Corregido.drawio` — módulos principales.
6. `06_Diagrama_Clases_Diseno_API.drawio` — operaciones públicas de controladores y relaciones Eloquent verificadas.
7. `Prototipo_Interfaz_Web.drawio` y `Prototipo_Interfaz_Android.drawio` — wireframes; no son capturas ni una aprobación visual.
8. `Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio` — reconstrucción aproximada de seis meses, no historial certificado.
9. `06_Cronograma_15_dias.drawio` — planificación relativa de cierre.

Los `.drawio` se abren en diagrams.net y se pueden importar a Lucidchart. Los documentos Lucid son archivos independientes; el índice en `README_Lucid.md` separa los ER actuales de la versión conceptual histórica y de los demás diagramas que aún requieren cotejo.

## Hechos usados

- Web: Vue 3, TypeScript y Vite.
- API: Laravel 12, PHP y Sanctum.
- Android: Java, Retrofit y Gson; consultas de panel, productos, clientes y facturas.
- Infraestructura local: Docker Compose con Nginx, PHP-FPM y MySQL 8.0; volúmenes `db_data` y `api_storage`.
- Fotos web: `storage/app/public/products/`; logos: `storage/app/public/logos/`. Android no carga fotos.
- ARCA, Mercado Pago e índice/padrón son integraciones presentes en el código; no se atribuye validación productiva sin evidencia.
