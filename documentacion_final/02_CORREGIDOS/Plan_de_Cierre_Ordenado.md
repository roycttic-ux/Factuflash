# Cierre del final — FactuFlash

Ordené las tareas por dependencia: primero lo que ya se puede cerrar con documentos y código; después lo que necesita una prueba local; al final lo que requiere servicios externos, aprobación o acceso institucional.

## 1. Hecho y revisado

- Se leyó la lista oficial y se armó la [matriz de entregables](Matriz_Trazabilidad_Entregables.md).
- Se separaron requisitos funcionales y no funcionales de web y Android.
- Se agregaron manuales, seguridad, FODA, SCAMPER revisado, factibilidad preliminar y relevamiento de usuario.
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
- El último despliegue de GitHub Actions falló en SCP con `can't connect without a private SSH key or password`; el paso de instalación se omitió. El flujo se actualizó para admitir `VPS_PASSWORD` o una clave privada `VPS_SSH_KEY`, junto con `VPS_HOST`; `VPS_SSH_PASSPHRASE` es opcional. Configurar los secretos en GitHub → Settings → Secrets and variables → Actions y luego iniciar el flujo desde Actions → Despliegue de FactuFlash → Run workflow. No enviar contraseñas por el chat. Comprobar la web antes de presentarla como actualizada.
- Diferenciar simulaciones, homologación y emisión real de ARCA.
- Probar respaldo y restauración de MySQL (`db_data`) y archivos (`api_storage`).
- Crear y probar cuentas temporales en el entorno que se vaya a usar para la mesa; compartirlas solo por el canal institucional.

## 6. Cierre institucional

El PDF público se generó desde fuentes Markdown y no contiene las imágenes Lucid actuales. `main.tex` es una fuente alternativa: Codex confirmó que compila, pero esa compilación no reemplaza ni exporta el PDF público. Regenerar el documento adecuado, revisar todas sus páginas y recién entonces enviarlo al tutor y seguir el procedimiento institucional para coordinar la defensa.

La matriz coteja tanto la consigna Da Vinci 2025.05 como la lista de relevamiento 2026-02. Los enlaces a los casos de uso y los dos ER Lucid vigentes están en `03_DIAGRAMAS/README_Lucid.md`. El guion para los videos está preparado, pero faltan las grabaciones; tampoco se localizaron registros de los dos parciales ni del simulacro.

## Estado actual

Hay una base documental amplia, el frontend y el APK compilan, ambos repositorios son independientes y el APK de evaluación está publicado. El seeder web quedó verificado en CI para titular, administrador, cajero y usuario general solo en local/testing; requiere `FACTUFLASH_DEMO_PASSWORD` y todavía no se ejecutó contra la base local del usuario. El backend Android de prueba prepara un titular ficticio en SQLite aislada. Ninguna de estas cuentas está validada en la demo pública ni para la mesa. **La entrega todavía no está cerrada**: faltan pruebas de aceptación con evidencia, validar la demo pública, probar la app en dispositivo, preparar cuentas temporales para la mesa en el entorno que se use y obtener revisión del tutor.
