# Cierre del final — FactuFlash

Ordené las tareas por dependencia: primero lo que ya se puede cerrar con documentos y código; después lo que necesita una prueba local; al final lo que requiere servicios externos, aprobación o acceso institucional.

## 1. Hecho y revisado

- Se leyó la lista oficial y se armó la [matriz de entregables](Matriz_Trazabilidad_Entregables.md).
- Se separaron requisitos funcionales y no funcionales de web y Android.
- Se agregaron manuales, seguridad, FODA, SCAMPER revisado, factibilidad preliminar y relevamiento de usuario.
- Se redactaron el [Plan de Negocios de FactuFlash](Plan_de_Negocios_FactuFlash.md) y la [Guía Oral de Modelos Estratégicos](Guia_Oral_Modelos_Estrategicos.md), con Canvas, mercado, ingresos, costos y punto de equilibrio. El ejemplo económico está marcado como supuesto; faltan los costos reales.
- Se actualizó la guía de exposición con el alcance real de web y Android, las relaciones del ER, infraestructura y rutas de imágenes.
- El diagrama de casos de uso de Lucid incluye administración de usuarios, ajuste de precios por inflación y consulta móvil; se validó su distribución y conectores.
- La ejecución 9 de GitHub Actions pasó 109 pruebas de API (432 aserciones), compiló la interfaz web y verificó el seeder de los cuatro perfiles ficticios en CI. La clave usada fue efímera y no se publica.
- Android completó el run 24 de GitHub Actions, con compilación y prueba automatizada de interfaz en emulador; el backend de la prueba es local.
- El código Android tiene Git local separado del web, con commit inicial `79b6636`.

## 2. Fácil: datos y orden

- La portada ya incluye los logos disponibles, los datos institucionales y una captura de la landing local. Completar la fecha real y aclarar al exponer que el panel de esa landing muestra datos de ejemplo.
- Pedir al tutor que confirme el formato de FODA, SCAMPER, mapa de empatía y buyer persona.
- Usar como referencia los dos ER de Lucid cotejados con migraciones y el nuevo diagrama de casos de uso. Las vistas locales `.drawio`, prototipos, interfaces y clases de diseño son artefactos aparte; clases, arquitectura y componentes conservan revisión pendiente del tutor.
- Completar el [informe de relevamiento](Informe_de_Relevamiento_FactuFlash.md): localizar la fuente primaria de la entrevista y el formulario/registros de encuesta. No usar la mención de cinco respuestas hasta verificarla; si los originales no existen, levantar respuestas nuevas y reportar la cantidad real, sin mezclarlas con la entrevista.

## 3. Prueba de aceptación

- Instalar el APK en un Android/emulador y guardar capturas del acceso y las consultas.
- Ejecutar casos web y móvil; anotar fecha, entorno, versión y resultado observado.
- Ejecutar el seeder con una clave elegida en el `.env` local, probar los permisos de los cuatro perfiles y registrar resultados; no usar estas cuentas en producción.
- Probar el inicio de sesión y los flujos de la demo web; abrir desde una sesión limpia los enlaces públicos del APK, repositorios y documentación.

Compilar no demuestra que todos los flujos estén probados.

## 4. Diagramas y presentación

- Revisar los prototipos web/móvil, el inventario de interfaces API y el diagrama de clases de diseño que ya se prepararon como borradores.
- Usar `Guion_Videos_Demo_y_Comercial.md` para grabar los dos videos; confirmar primero la cuenta y el recorrido que se mostrarán.
- Los modelos ER de Lucid se separaron en dos vistas legibles y se contrastaron con las migraciones; revisar componentes y arquitectura contra la configuración vigente.
- Sustentar el cronograma con registros fechados o mantenerlo rotulado como estimado.
- Ajustar exposición y guion para distinguir funciones implementadas de ideas futuras.

## 5. Publicación e integraciones

- Repositorio Android separado publicado en GitHub (https://github.com/roycttic-ux/FactuFlashMovil); `origin/main` incluye las traducciones, el APK de evaluación en español y su informe; commits recientes ejecución de CI 24 (`47356934406`).
- El despliegue web al VPS se completó el 9/12/2026 con `DEPLOY_OK`. Nginx validó, las migraciones figuraron ejecutadas y la portada y `/app/` respondieron desde Internet. La web/API se sincronizó con GitHub hasta el commit `e6b16da`. Esto no prueba el inicio de sesión con una cuenta real ni los flujos fiscales o de pago.
- Diferenciar simulaciones, homologación y emisión real de ARCA.
- Probar respaldo y restauración de MySQL (`db_data`) y archivos (`api_storage`).
- Crear y probar cuentas temporales en el entorno que se vaya a usar para la mesa; compartirlas solo por el canal institucional.

## 6. Cierre institucional

El PDF público se generó desde fuentes Markdown y no contiene las imágenes Lucid actuales ni el nuevo plan de negocios y guía oral. `main.tex` es una fuente alternativa y no reemplaza ni exporta el PDF público. Regenerar el documento único, revisar todas sus páginas y recién entonces enviarlo al tutor y seguir el procedimiento institucional para coordinar la defensa.

La matriz coteja tanto la consigna Da Vinci 2025.05 como la lista de relevamiento 2026-02. Los enlaces a los casos de uso y los dos ER Lucid vigentes están en `03_DIAGRAMAS/README_Lucid.md`. El guion para los videos está preparado, pero faltan las grabaciones; tampoco se localizaron registros de los dos parciales ni del simulacro.

## Estado actual

Hay una base documental amplia, el frontend y el APK compilan, los repositorios son independientes, la web está desplegada en el VPS y los cambios están sincronizados con el repositorio web nuevo. El seeder web quedó verificado en CI para titular, administrador, cajero y usuario general solo en local/testing; todavía no se ejecutó contra la base local del usuario. El backend Android de prueba prepara un titular ficticio en SQLite aislada. Ninguna de esas cuentas fue validada para la mesa. **La entrega todavía no está cerrada**: faltan pruebas de aceptación manuales con evidencia, probar el APK en teléfono y contra el servidor, preparar cuentas de evaluación en el entorno que se vaya a mostrar, incorporar los diagramas Lucid al PDF final, completar costos reales del plan de negocios y obtener revisión del tutor.
