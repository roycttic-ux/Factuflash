# FactuFlash: carpeta de entrega

**Proyecto:** Sistema web de gestión y facturación, con app Android de consulta.  
**Estudiante:** Ulises Roig; proyecto individual.  
**Correo institucional:** ulises.roig@davinci.edu.ar.  
**Repositorio web/API:** https://github.com/roycttic-ux/Factuflash.  
**Proyecto Android:** `C:\xampp\htdocs\factuflashmovil`, con Git y remoto separado: https://github.com/roycttic-ux/FactuFlashMovil.

## Cómo empezar

1. Abrí `index.html` para encontrar los archivos de esta carpeta.
2. Leé las consignas de `00_CONSIGNAS/` y luego `02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md`, que coteja la guía 2025.05 y el relevamiento de grupos 2026-02. El checklist Word conserva el cotejo anterior y se mantiene como referencia.
3. Leé `Guia_Estudio_y_Defensa_FactuFlash.md` para estudiar la arquitectura, los diagramas, el almacenamiento de fotos y las preguntas de exposición.
4. Leé `Android_Estado_Verificado.md` para el alcance y la descarga de la app móvil.
5. Si vas a grabar la demo o el video comercial, usá `Guion_Videos_Demo_y_Comercial.md`; el guion no reemplaza la grabación ni la prueba.
6. Conservá `01_ORIGINALES/` sin cambios y usá las versiones de `02_CORREGIDOS/` para la entrega.

## Archivos principales

- `00_CONSIGNAS/`: lista de entregables 2025.05, lista de relevamiento 2026-02 y pasos de presentación recibidos de la institución.
- `01_ORIGINALES/`: propuestas y presentaciones originales, conservadas como referencia.
- `02_CORREGIDOS/`: matriz oficial, requisitos separados web/Android, casos de uso, manuales, FODA, SCAMPER, investigación de usuarios, factibilidad y seguridad.
- `03_DIAGRAMAS/`: diagramas editables, anexos y cronogramas. La cronología de junio a diciembre muestra hitos verificables y marca como faltante el período sin commits identificables.
- `04_PDF_FINAL_BORRADOR/`: fuentes LaTeX y compilación de trabajo. El PDF publicado necesita regenerarse para incluir el DER actualizado y revisar otra vez sus páginas; sigue siendo borrador mientras falten pruebas de aceptación, evidencias institucionales y aprobación del tutor.
- `Guia_Estudio_y_Defensa_FactuFlash.md`: guía de estudio oral y técnica.
- `Android_Estado_Verificado.md`: funciones comprobadas, límites y APK móvil.
- `Guion_Videos_Demo_y_Comercial.md`: texto de apoyo para grabaciones todavía pendientes.
- `05_Cuentas_Prueba_Locales.md`: datos de las cuentas locales de prueba; no compartir ni publicar como acceso de producción.

## Hechos técnicos confirmados

La web está hecha con Vue 3/TypeScript/Vite; la API usa Laravel 12, PHP 8.2 y Sanctum; Docker declara MySQL 8.0, PHP-FPM y Nginx. Web y Android se comunican con la API; el móvil es una aplicación de consulta.

La API web guarda imágenes de producto en `api/storage/app/public/products/` y logos comerciales en `api/storage/app/public/logos/`. MySQL conserva las rutas y los bytes quedan en archivos. El volumen Docker `api_storage` persiste el directorio `storage`. La aplicación Android no permite subir fotos; su logo está empaquetado en el APK.

El frontend compiló con `npm run build` el 4/12/2026. Android compiló y generó un APK de depuración el mismo día. Android completó una prueba automatizada de interfaz en emulador con API local/SQLite y Turnstile simulado; no equivale a una prueba con dispositivo físico, servidor público ni aceptación integral.

## Pendientes que impiden cerrar la entrega

- La portada y el acceso de `https://factuflash.com.ar` respondieron HTTP 200 el 4 de diciembre de 2026. El acceso público aún muestra «EMAIL» en inglés, aunque el código está en español. El despliegue de los cambios no llegó al servidor porque SCP no recibió clave SSH ni contraseña; faltan acceso autenticado y operaciones.
- Comprobar desde una sesión sin iniciar que abran los repositorios separados, el APK de evaluación y la documentación pública: https://github.com/roycttic-ux/Factuflash/tree/main/documentacion_final.
- Instalar el APK en un dispositivo y registrar evidencia visual.
- Ejecutar los casos de aceptación en web y móvil y completar resultados.
- Revisar con el tutor los prototipos móvil/web, las interfaces entre sistemas y el diagrama de clases de diseño ya preparados.
- Confirmar las fechas del Gantt y consolidar la encuesta/entrevista desde su fuente.
- Revisar la configuración de TLS y el estado del despliegue público.
- Cotejar el modelo ER y los diagramas con las migraciones/clases actuales.
- El PDF único con anexos ya está compilado y revisado visualmente; queda pendiente una última revisión institucional y del tutor.
- El guion para los videos demo y comercial está en `Guion_Videos_Demo_y_Comercial.md`. Grabar ambos con cuentas y recorridos comprobados; probar antes el acceso y las operaciones de la demo.
- Recuperar registros del primer parcial, segundo parcial y simulacro si fueron realizados.
- Solicitar revisión y aprobación del tutor; solo después seguir los pasos institucionales de defensa.

No se debe llamar “aprobado” o “listo para entregar” a un borrador que mantiene esos pendientes.
**Actualización de repositorios y APK**

El código web y el cliente Android están en proyectos separados. La rama Android se publica en https://github.com/roycttic-ux/FactuFlashMovil; la web/API continúa en https://github.com/roycttic-ux/Factuflash. El APK de evaluación se obtiene desde https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406, run 24, artefacto 15852658103 (vence el 3/1/2027). Es una compilación de depuración, no una versión de tienda. CI completó una prueba de interfaz en emulador con API local; falta instalarlo en teléfono físico y probar contra un servidor real.
