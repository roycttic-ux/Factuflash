# Matriz de entregables — FactuFlash

**Base de cotejo:** consigna Da Vinci «Entregables.pdf», versión 2025.05, y lista de relevamiento «DV-SF-20262c-RELEVAMIENTO GRUPOS SF 2026-02 - Lista de entregables.pdf» (ambas copias en `00_CONSIGNAS`), junto con el código web/API y Android locales. **Revisión:** 11 de diciembre de 2026. «Disponible» significa que existe un artefacto identificable; no equivale a prueba completa ni aprobación del tutor.

## Planificación

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Cronograma/Gantt | `03_DIAGRAMAS/Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio` | **Parcial:** reconstrucción estimada; cotejar fechas con commits/bitácora. |
| Propuesta/planificación | `02_CORREGIDOS/FactuFlash_Propuesta_Corregida.docx` | **Parcial:** revisar con tutor y datos de portada. |
| FODA | `02_CORREGIDOS/Analisis_FODA_FactuFlash.md` | **Disponible como preliminar:** las oportunidades y amenazas son hipótesis de análisis. |
| Mapa de empatía | [`Informe_de_Relevamiento_FactuFlash.md`](Informe_de_Relevamiento_FactuFlash.md) y `Relevamiento_Usuario_Empatia_y_Persona.md` | **Parcial y exploratorio:** hay un resumen secundario de entrevista; falta su fuente primaria. |
| Encuesta histórica | [Google Form para responder](https://docs.google.com/forms/d/e/1FAIpQLSdLFFFeS7158fB4Yd5yhC4NBW7Qw58s1UpWwQG4Ddezn6JGag/viewform?usp=header); hoja privada; [resultados agregados](Informe_de_Relevamiento_FactuFlash.md). | **Verificada:** cinco respuestas del 2/10/2025. El formulario solicita nombre y edad, por lo que no es anónimo; proteger la exportación y documentar método/consentimiento. |
| Buyer persona | `Relevamiento_Usuario_Empatia_y_Persona.md`; ver límites en [`Informe_de_Relevamiento_FactuFlash.md`](Informe_de_Relevamiento_FactuFlash.md). | **Parcial:** perfil anónimo basado en un resumen de entrevista; no representa el mercado y debe confirmarse con la fuente primaria. |
| Benchmarking | `04_PDF_FINAL_BORRADOR/comparacion.tex` | **Parcial:** fuentes enlazadas, falta verificar vigencia y documentar método. |
| SCAMPER | `02_CORREGIDOS/SCAMPER_y_Alcance_Real.md` y originales | **Disponible revisado:** diferenciar ideas de funciones implementadas. |
| Factibilidad | `02_CORREGIDOS/Factibilidad_FactuFlash.md` | **Disponible provisional:** sin costos respaldados ni validación comercial suficiente. |
| Plan de negocios de la aplicación | [`Plan_de_Negocios_FactuFlash.md`](Plan_de_Negocios_FactuFlash.md); [PDF del plan y guía oral](../Plan_de_Negocios_y_Guia_Modelos_Estrategicos.pdf) | **Disponible como propuesta académica:** Canvas y análisis de mercado redactados; la encuesta es exploratoria, faltan costos reales para cerrar el punto de equilibrio y confirmar condiciones del plan con el tutor. |
| Defensa de Modelos Estratégicos | [`Guia_Oral_Modelos_Estrategicos.md`](Guia_Oral_Modelos_Estrategicos.md) | **Disponible como guía de estudio:** cubre los temas de la consigna y diferencia datos, hipótesis y pendientes; practicar coloquio oral. |

## Requisitos y análisis

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Requisitos funcionales web | `02_CORREGIDOS/Requisitos_Funcionales_y_No_Funcionales.md`, sección web | **Disponible como borrador cotejado con código:** falta aceptación funcional. |
| Requisitos funcionales Android | Mismo archivo, sección Android | **Disponible como borrador cotejado con código:** falta prueba en dispositivo. |
| Requisitos no funcionales web | Mismo archivo, sección web | **Parcial:** criterios definidos; varias propiedades requieren prueba. |
| Requisitos no funcionales Android | Mismo archivo, sección Android | **Parcial:** configuración revisada; falta validación dinámica. |
| Casos de uso y especificación | `02_CORREGIDOS/Casos_de_Uso_y_Especificaciones_FactuFlash.md` | **Disponible:** confirmar nombres de roles/pantallas en la demo. |
| Diagrama de casos de uso | `03_DIAGRAMAS/01_Casos_de_Uso_Desde_Cero.drawio`; [modelo Lucid actualizado](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt) | **Disponible en Lucid y cotejado con el código:** Android inicia sesión y consulta; el dibujo local es una variante aparte. Falta la revisión del tutor. |
| Casos de prueba | `03_DIAGRAMAS/Casos_de_Prueba_FactuFlash.md`, suite Laravel y [ejecución Android 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) | **Parcial:** GitHub Actions run 9 aprobó 109 pruebas y 432 aserciones de API, compilación web y seeder de los cuatro perfiles en entorno de CI; Android completó consultas automatizadas en emulador contra API/SQLite de prueba. Faltan aceptación manual web, teléfono físico y evidencia del entorno real. |

## Diseño y arquitectura

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Diagrama de clases | `03_DIAGRAMAS/03_Clases_Desde_Cero_Verificado.drawio` | **Parcial:** conceptual; confirmar relaciones con modelos Laravel. |
| Diagrama entidad-relación | `03_DIAGRAMAS/02_Entidad_Relacion_Desde_Cero_Verificado.drawio`; [ER Lucid de facturación](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt) y [ER Lucid de configuración y envíos](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt) | **Disponible como dos vistas parciales:** entidades, campos y claves foráneas de negocio revisados contra las migraciones. Se separaron para facilitar la lectura; no incluyen tablas del framework ni reemplazan el esquema físico completo. |
| Prototipo móvil | `03_DIAGRAMAS/Prototipo_Interfaz_Android.drawio` | **Disponible como wireframe:** boceto basado en el alcance observado; no es captura ni prueba de aceptación. |
| Prototipo web | `03_DIAGRAMAS/Prototipo_Interfaz_Web.drawio` | **Disponible como wireframe:** organiza módulos existentes; no es captura real ni aprobación de diseño. |
| Interfaces entre sistemas | `03_DIAGRAMAS/Interfaces_Entre_Sistemas_FactuFlash.md` | **Disponible como inventario de rutas:** payloads y códigos de respuesta deben cotejarse por operación. |
| Diagrama de clases de diseño | `03_DIAGRAMAS/06_Diagrama_Clases_Diseno_API.drawio` | **Disponible como borrador técnico:** firmas públicas y asociaciones revisadas; falta revisión del tutor. |
| Diseño de arquitectura | `03_DIAGRAMAS/04_Arquitectura_Corregida.drawio` y versión Lucid actualizada. | **Disponible como borrador alineado:** TLS y disponibilidad productiva requieren validación. |
| Diagrama de componentes | `03_DIAGRAMAS/05_Componentes_Corregido.drawio` y versión Lucid actualizada. | **Disponible como borrador alineado:** revisar con tutor. |
| Trazabilidad | Esta matriz. | **Disponible como borrador:** actualizar con cada evidencia de aceptación. |

## Manuales

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Manual de usuario | `02_CORREGIDOS/Manual_de_Usuario_FactuFlash.md` | **Disponible como borrador:** probar pasos y agregar capturas. |
| Manual de instalación | `02_CORREGIDOS/Manual_de_Instalacion_FactuFlash.md` | **Disponible como borrador:** ejecutar el procedimiento en entorno limpio. |

## Producto y acceso

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Repositorio web/API | `https://github.com/roycttic-ux/Factuflash` | **Disponible y sincronizado:** commit `e6b16da` incluye los cambios integrados. El CI previo pasó API, compilación web y seeder local simulado. |
| Repositorio Android separado | [https://github.com/roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil), rama `main`, con commits recientes ejecución de CI 24 (`47356934406`). | **Disponible:** público; `origin/main` verificado. El APK de evaluación está en `releases/`; la base SQLite y los datos locales siguen excluidos. |
| APK | [Descarga directa de la versión de depuración](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) | **Disponible para evaluación:** ejecución y copia en `releases/` del repositorio Android; la descarga del artefacto de Actions puede pedir inicio de sesión. Integridad cotejada con el archivo local; falta instalar y probar en un dispositivo. No es una versión firmada para tienda. |
| Demo web | `https://factuflash.com.ar` y `https://factuflash.com.ar/app/#/login` | **Desplegada el 9/12/2026:** el paquete al VPS concluyó con `DEPLOY_OK`; Nginx validó, las migraciones figuran ejecutadas y la portada y la ruta `/app/` respondieron desde Internet. Esto no valida credenciales, operaciones completas, pagos ni emisión fiscal real. |
| Usuarios de prueba por rol | [`05_Cuentas_Prueba_Locales.md`](../05_Cuentas_Prueba_Locales.md), `api/database/seeders/DatabaseSeeder.php`; Android: `FactuFlashMovil/tools/prepare-backend.php`. | **Parcial:** el seeder web crea y el CI comprobó titular, administrador, cajero y usuario general, limitado a local/testing; todavía no se ejecutó contra la base local del usuario. Android tiene un titular ficticio en SQLite aislada. No hay cuentas verificadas para la demo pública ni para la mesa. |
| Enlace a documentación | [Carpeta pública de documentación](https://github.com/roycttic-ux/Factuflash/tree/main/documentacion_final) | **Disponible:** la carpeta pública incluye PDF integral, fuentes, manuales, matriz y diagramas. La demo pública todavía requiere actualizarse y validar sus accesos y operaciones. |

## Presentación, seguimiento y seguridad

| Entregable | Evidencia | Estado y acción |
|---|---|---|
| Demo/video de funcionalidad | `Guion_Videos_Demo_y_Comercial.md`; no se encontró video final. | **Pendiente:** grabar con recorrido y cuenta ya verificados. |
| Presentación de exposición | `02_CORREGIDOS/FactuFlash_Presentacion_Corregida.pptx` | **Parcial:** revisar datos, diagramas y tiempos con tutor. |
| Imagen representativa de portada | `04_PDF_FINAL_BORRADOR/assets/captura_landing_web_2026-12-04.png` | **Incluida con aclaración:** captura real de la landing local; el panel ilustrado contiene datos de ejemplo y no es una pantalla autenticada. |
| Video comercial | Guion en `Guion_Videos_Demo_y_Comercial.md`; no se encontró video grabado. | **Pendiente** si corresponde como pieza separada. |
| Seguimiento del primer parcial | No se encontró evidencia identificable en el paquete final. | **Pendiente:** recuperar el registro institucional si existe. |
| Seguimiento del segundo parcial | No se encontró evidencia identificable. | **Pendiente:** recuperar el registro si existe. |
| Simulacro de tesis/exposición | No se encontró acta o registro. | **Pendiente:** adjuntar evidencia si se realizó. |
| Especificaciones de seguridad | `02_CORREGIDOS/Especificaciones_de_Seguridad_FactuFlash.md` | **Disponible como análisis:** las verificaciones pendientes están diferenciadas. |

## Documento único

El PDF publicado (`FactuFlash_Proyecto_Final.pdf`) se generó desde fuentes Markdown; no se produce desde `04_PDF_FINAL_BORRADOR/main.tex`, que es una fuente LaTeX alternativa. El PDF todavía no incluye las imágenes de los diagramas Lucid actuales ni el nuevo plan de negocios y la guía oral. Debe regenerarse e inspeccionarse visualmente. Sigue como borrador porque faltan pruebas de aceptación con evidencia, validar cuentas de evaluación, completar evidencia institucional y recibir la revisión del tutor.

## Cotejo adicional con la lista de relevamiento 2026-02

La lista institucional agrupa los puntos en diez categorías. Esta tabla los conserva con sus nombres para que puedan cotejarse uno por uno; el estado es documental y no significa aprobación.

| Categoría y entregable | Evidencia localizada | Estado / paso pendiente |
|---|---|---|
| 1. Planificación — propuesta / planificación | `02_CORREGIDOS/FactuFlash_Propuesta_Corregida.docx`; cronograma editable | Parcial; revisión del tutor y fechas reales por cotejar. |
| 1. Planificación — Gantt | `03_DIAGRAMAS/Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio` | Estimado; no prueba el historial real de trabajo. |
| 1. Planificación — FODA | `02_CORREGIDOS/Analisis_FODA_FactuFlash.md` | Preliminar; oportunidades y amenazas son hipótesis. |
| 1. Planificación — mapa de empatía | `02_CORREGIDOS/Relevamiento_Usuario_Empatia_y_Persona.md` | Exploratorio; basado en un resumen secundario de entrevista. |
| 1. Planificación — relevamiento de encuesta | [Formulario existente](https://docs.google.com/forms/d/e/1FAIpQLSdLFFFeS7158fB4Yd5yhC4NBW7Qw58s1UpWwQG4Ddezn6JGag/viewform?usp=header); informe agregado | Cinco respuestas del 2/10/2025. Formulario accesible, pero recoge nombre y edad; falta documentar difusión/consentimiento y conservar privada la exportación. |
| 1. Planificación — buyer persona | `02_CORREGIDOS/Relevamiento_Usuario_Empatia_y_Persona.md` | Parcial; persona anónima derivada de un resumen no confirmado con la fuente. |
| 1. Planificación — benchmarking / competencia | `04_PDF_FINAL_BORRADOR/comparacion.tex` | Exploratorio; sin prueba independiente ni comparación de precios. |
| 1. Planificación — SCAMPER | `02_CORREGIDOS/SCAMPER_y_Alcance_Real.md` | Disponible; las propuestas están diferenciadas de las funciones actuales. |
| 1. Planificación — viabilidad | `02_CORREGIDOS/Factibilidad_FactuFlash.md` | Provisional; faltan costos respaldados y validación comercial/legal. |
| 2. Requisitos — funcionales Mobile y Web | `02_CORREGIDOS/Requisitos_Funcionales_y_No_Funcionales.md` | Borrador cotejado con código; falta aceptación funcional y prueba en dispositivo. |
| 2. Requisitos — no funcionales Mobile y Web | Mismo documento | Parcial; criterios definidos, faltan comprobaciones dinámicas. |
| 3. Análisis — especificación de casos de uso | `02_CORREGIDOS/Casos_de_Uso_y_Especificaciones_FactuFlash.md` | Borrador; cotejar roles y pantallas en un recorrido real. |
| 3. Análisis — diagrama de casos de uso | [Modelo Lucid de casos de uso](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt); `.drawio` local aparte | Disponible y cotejado con el alcance real; falta revisión del tutor. |
| 3. Análisis — casos de prueba | `03_DIAGRAMAS/Casos_de_Prueba_FactuFlash.md`; suite Laravel | Parcial; 109 pruebas y 432 aserciones pasaron localmente con PHP 8.2 y SQLite en memoria; faltan recorridos manuales con evidencia. |
| 4. Diseño — diagrama de clases | `03_DIAGRAMAS/03_Clases_Desde_Cero_Verificado.drawio` | Conceptual; contrastar relaciones con modelos Laravel. |
| 4. Diseño — DER | [Lucid: facturación](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt); [Lucid: configuración y envíos](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt); `.drawio` local parcial | Disponible en dos vistas de negocio contrastadas con migraciones; no incluye todas las tablas del framework.
| 4. Diseño — prototipo de interfaz Mobile y Web | `03_DIAGRAMAS/Prototipo_Interfaz_Android.drawio`; `Prototipo_Interfaz_Web.drawio` | Wireframes; son bocetos, no capturas ni pruebas de aceptación. |
| 4. Diseño — interfaces entre sistemas | `03_DIAGRAMAS/Interfaces_Entre_Sistemas_FactuFlash.md` | Inventario disponible; payloads y respuestas requieren cotejo por operación. |
| 4. Diseño — diagrama de clases de diseño | `03_DIAGRAMAS/06_Diagrama_Clases_Diseno_API.drawio` | Borrador técnico; cotejar firmas y asociaciones con el código. |
| 5. Arquitectura — diseño de arquitectura | `03_DIAGRAMAS/04_Arquitectura_Corregida.drawio` | Borrador alineado; TLS y disponibilidad productiva no están comprobados. |
| 5. Arquitectura — diagrama de componentes | `03_DIAGRAMAS/05_Componentes_Corregido.drawio` | Borrador alineado; revisión del tutor pendiente. |
| 6. Trazabilidad — documento de trazabilidad | Esta matriz | Disponible como borrador; actualizar con nueva evidencia. |
| 7. Manuales — usuario e instalación, separados | `02_CORREGIDOS/Manual_de_Usuario_FactuFlash.md`; `Manual_de_Instalacion_FactuFlash.md` | Borradores; ejecutar pasos y agregar capturas si las pide la mesa. |
| 8. Producto — repositorios de código fuente | [Web/API](https://github.com/roycttic-ux/Factuflash); [Android](https://github.com/roycttic-ux/FactuFlashMovil) | Disponibles en repositorios diferentes. Web/API sincronizado hasta `e6b16da`; Android conserva su historial separado. |
| 8. Producto — App Mobile (APK) | [APK Android de depuración](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) | Disponible para evaluación; falta instalación y prueba visual en un teléfono. |
| 8. Producto — App Web / Escritorio | [Sitio desplegado](https://factuflash.com.ar) | Despliegue al VPS completado el 9/12/2026 (`DEPLOY_OK`); Nginx y migraciones verificadas y páginas públicas respondieron desde Internet. Aún faltan las pruebas manuales de acceso y operaciones con una cuenta de evaluación. |
| 8. Producto — usuarios y credenciales por rol | [`05_Cuentas_Prueba_Locales.md`](../05_Cuentas_Prueba_Locales.md); seeder web y backend Android de prueba | Parcial: el seeder prepara cuatro perfiles web locales, aún no ejecutados; Android prepara un titular en SQLite aislada. Ninguna cuenta fue validada en el sitio público ni para la mesa. Las credenciales no se publican. |
| 8. Producto — link a documentación | [Carpeta pública](https://github.com/roycttic-ux/Factuflash/tree/main/documentacion_final), con PDF, fuentes, manuales, matriz y diagramas. | Disponible; los originales y las consignas institucionales se conservan localmente. |
| 9. Presentación — video demo / funcionamiento | Sitio y APK indicados arriba | No hay video ni recorrido completo verificado; grabarlo luego de probar ambos productos. |
| 9. Presentación — material / video comercial | `02_CORREGIDOS/FactuFlash_Presentacion_Corregida.pptx` | Presentación en borrador; no se encontró video comercial. Revisar con tutor. |
| 10. Seguimiento — 1.er parcial, 2.º parcial y simulacro de tesis | No se encontró acta o registro en el paquete | Pendiente; adjuntar evidencia institucional si existe o se realiza. |
| Sin categoría — especificaciones de seguridad | `02_CORREGIDOS/Especificaciones_de_Seguridad_FactuFlash.md` | Análisis disponible; no es auditoría. Pruebas de permisos y restauración siguen pendientes. |

### Cotejo de la consigna Da Vinci 2025.05

El PDF integral contiene portada con logos, nombre, datos del alumno y una captura real de la landing local, además de índice, paginación y anexos. El panel que aparece en la landing es ilustrativo y usa datos de ejemplo; no es una pantalla autenticada. Falta confirmar la fecha de defensa. La consigna requiere además demo de ambas aplicaciones, cuentas de acceso por roles y validación del tutor: esos puntos no se declaran cumplidos sin evidencia.





