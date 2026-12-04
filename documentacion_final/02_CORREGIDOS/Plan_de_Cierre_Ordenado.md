# Cierre del final — FactuFlash

Ordené las tareas por dependencia: primero lo que ya se puede cerrar con documentos y código; después lo que necesita una prueba local; al final lo que requiere servicios externos, aprobación o acceso institucional.

## 1. Hecho y revisado

- Se leyó la lista oficial y se armó la [matriz de entregables](Matriz_Trazabilidad_Entregables.md).
- Se separaron requisitos funcionales y no funcionales de web y Android.
- Se agregaron manuales, seguridad, FODA, SCAMPER revisado, factibilidad preliminar y relevamiento de usuario.
- Se actualizó la guía de defensa con las rutas de imágenes confirmadas en Laravel y con el alcance real de Android.
- El frontend web compiló con Vite el 4 de diciembre de 2026.
- Android completó el run 24 de GitHub Actions, con compilación y prueba automatizada de interfaz en emulador; el backend de la prueba es local.
- El código Android tiene Git local separado del web, con commit inicial `79b6636`.

## 2. Fácil: datos y orden

- La portada ya incluye los logos disponibles, los datos institucionales y una captura de la landing local. Completar la fecha real y aclarar al exponer que el panel de esa landing muestra datos de ejemplo.
- Pedir al tutor que confirme el formato de FODA, SCAMPER, mapa de empatía y buyer persona.
- Elegir una versión final por diagrama y cotejarla con el proyecto actual. Se añadieron bocetos web/Android, interfaces API y un diagrama de clases de diseño; siguen sujetos a revisión del tutor.
- Confirmar con la fuente la entrevista y consolidar las encuestas sin mezclar ambos instrumentos.

## 3. Prueba de aceptación

- Instalar el APK en un Android/emulador y guardar capturas del acceso y las consultas.
- Ejecutar casos web y móvil; anotar fecha, entorno, versión y resultado observado.
- Probar permisos con cuentas ficticias por rol.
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
- Revisar TLS y despliegue antes de afirmar que la demo está disponible.
- Diferenciar simulaciones, homologación y emisión real de ARCA.
- Probar respaldo y restauración de MySQL (`db_data`) y archivos (`api_storage`).
- Preparar cuentas temporales por rol y compartirlas solo por el canal institucional.

## 6. Cierre institucional

El PDF único con anexos ya tiene una compilación revisada, pero esa copia precede al DER actualizado. Regenerarlo, revisar paginación y contenido, y recién entonces enviarlo al tutor y seguir el procedimiento institucional para coordinar la defensa.

La matriz coteja tanto la consigna Da Vinci 2025.05 como la lista de relevamiento 2026-02. Los enlaces a los dos ER Lucid vigentes están en 03_DIAGRAMAS/README_Lucid.md. El guion para los videos está preparado, pero faltan las grabaciones; tampoco se localizaron registros de los dos parciales ni del simulacro.

## Estado actual

Hay una base documental amplia, el frontend y el APK compilan, ambos repositorios son independientes y el APK de evaluación está publicado. La carpeta local de documentación ya incluye la matriz cotejada con la consigna y las cuentas ficticias para la API SQLite local. **La entrega todavía no está cerrada**: faltan pruebas de aceptación con evidencia, validar la demo pública, probar la app en dispositivo, preparar cuentas temporales para la mesa en el entorno que se use y obtener revisión del tutor.
