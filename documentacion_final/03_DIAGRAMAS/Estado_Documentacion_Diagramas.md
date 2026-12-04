# Estado de diagramas y anexos

La consigna incluye modelos y documentación de prueba. Las fuentes editables se encuentran en esta carpeta; la matriz general registra si cada elemento está disponible o requiere validación.

## Preparados

- Diagrama UML de casos de uso en Lucid para web, API y Android; actores y operaciones cotejados con el alcance implementado. [Abrir diagrama](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt). Android se limita a iniciar sesión y consultar datos; no emite facturas.
- Dos modelos ER Lucid, separados en facturación y configuración/envíos, alineados con las tablas y claves foráneas revisadas en las migraciones.
- Diagrama de clases conceptual.
- Arquitectura y componentes.
- Cronograma histórico estimado de seis meses y planificación relativa de 15 días.
- Casos de prueba con resultados esperados y columnas para resultado observado/evidencia.
- Wireframes web y Android rotulados como propuestas basadas en el alcance observado.
- Inventario de interfaces/API.
- Diagrama de clases de diseño con métodos públicos de controladores y relaciones de modelos.

## Pendiente para cierre

1. Ejecutar los escenarios manuales y completar fecha, entorno, versión, resultado real y evidencia.
2. Confirmar con el tutor el formato y nivel de detalle de modelos y prototipos.
3. Sustituir fechas estimadas del Gantt solo si hay registros confiables; si no, conservar la aclaración de que es una reconstrucción.
4. Completar el acceso y las operaciones de la demo pública; el despliegue actual sigue desactualizado. El APK está publicado para evaluación, pero falta probarlo en teléfono.
5. Regenerar el PDF con las exportaciones vigentes de los dos ER Lucid, incluido el DER actualizado, y revisar índice, paginación y todas las páginas.

No se declara validada la emisión fiscal productiva ante ARCA.
**Repositorios y APK a la fecha de revisión**

Los dos ER actuales están en Lucid: [facturación](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt) y [configuración/envíos](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt). La app Android tiene un repositorio separado en https://github.com/roycttic-ux/FactuFlashMovil y un APK de evaluación publicado en https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406. La ejecución 24 de GitHub Actions compiló y probó la app en un emulador contra API local/SQLite; la instalación en teléfono y la validación con backend real siguen pendientes. En los diagramas, representá la app móvil como cliente que consulta la API y no como emisor de facturas ni como carga de fotos: esas operaciones no están en el flujo Android revisado.
