# Documentación de FactuFlash

Índice del material preparado para el proyecto final. La documentación debe leerse junto con la lista oficial de entregables; los puntos no verificados se identifican como pendientes.

## Aplicaciones y código

- Sistema web y API: https://github.com/roycttic-ux/Factuflash
- Aplicación Android, en un repositorio separado: https://github.com/roycttic-ux/FactuFlashMovil
- [Estado técnico verificado de Android](Android_Estado_Verificado.md)
- [APK de evaluación y notas de la versión](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406)

El APK se obtiene desde la ejecución 24 de GitHub Actions (artefacto 15852658103, hasta el 3/1/2027). CI aprobó compilación y prueba de interfaz en emulador contra una API local con base SQLite de evaluación; queda probarlo en teléfono físico y contra un servidor real.

## Documento único

- [FactuFlash_Proyecto_Final.pdf](FactuFlash_Proyecto_Final.pdf) — borrador generado con fuentes Markdown de portada, propuesta, arquitectura, guía de exposición, cronograma y estados de verificación. No contiene las imágenes Lucid actuales; falta regenerarlo e inspeccionar la versión nueva antes de entregarlo.

## Documentos del final

- [Guía del paquete final](00_Paquete_Final_Unificado.md) — orden de lectura y estado general; la matriz y el plan llevan el detalle vigente.
- [Índice de diagramas Lucid y su estado](03_DIAGRAMAS/README_Lucid.md)
- [Guía de estudio y exposición](02_Guia_de_Exposicion.md) — sistema web y móvil, diagramas, guardado de imágenes e infraestructura.
- [Matriz de trazabilidad de entregables](02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md)
- [Cuentas de prueba locales](05_Cuentas_Prueba_Locales.md) — solo para bases aisladas de desarrollo.
- [Checklist Word anterior (2025.05)](02_CORREGIDOS/Checklist_Entregables_DaVinci.docx). Para el cotejo vigente, usar la matriz actualizada con la lista 2026-02.
- La copia de la consigna Da Vinci 2025.05 se conserva localmente y se excluye del repositorio público.
- La lista de relevamiento institucional 2026-02 también se conserva localmente y no se publica.
- [Plan de cierre](02_CORREGIDOS/Plan_de_Cierre_Ordenado.md)
- [Guion de los videos demo y comercial](Guion_Videos_Demo_y_Comercial.md) — texto de apoyo; los videos siguen pendientes.
- [Informe de relevamiento de usuarios](02_CORREGIDOS/Informe_de_Relevamiento_FactuFlash.md) — integra cinco respuestas históricas verificadas y deja claras sus limitaciones.
- [Generador opcional para una nueva ronda](02_CORREGIDOS/Crear_Formulario_Relevamiento.gs) — no ejecutarlo para duplicar la encuesta histórica ya respondida.
- [Análisis FODA](02_CORREGIDOS/Analisis_FODA_FactuFlash.md)
- [Manual de instalación](02_CORREGIDOS/Manual_de_Instalacion_FactuFlash.md)
- [Estado de la documentación y diagramas](03_DIAGRAMAS/Estado_Documentacion_Diagramas.md)
- [Fuente LaTeX y borradores anteriores](04_PDF_FINAL_BORRADOR/). `main.tex` compila en el editor de Codex, pero no es la fuente del PDF publicado ni lo actualiza.

## Criterio de revisión

No se considera completo un requisito solo porque exista un título o un diagrama relacionado. La matriz debe contrastarse con cada punto de la consigna y con evidencia del código o de una prueba ejecutada. ARCA, el despliegue web y la instalación móvil siguen sujetos a validación real.

## Verificación del 4 de diciembre de 2026

El frontend web compiló con `npm run build`. GitHub Actions ejecución 9 aprobó 109 pruebas de API (432 aserciones), compilación web y comprobación del seeder para cuatro perfiles de prueba en CI. En Android finalizaron `assembleDebug`, `testDebugUnitTest` y `lintDebug`; el APK publicado coincide con el archivo local. La portada y la pantalla pública de acceso respondieron HTTP 200. El acceso todavía muestra «EMAIL» en inglés, aunque el código fuente está en español; no se probaron credenciales ni operaciones. El último despliegue falló en SCP porque no recibió clave SSH ni contraseña, así que no copió los archivos ni ejecutó la instalación remota. El flujo ya admite `VPS_PASSWORD` o `VPS_SSH_KEY`, junto con `VPS_HOST`; revisar la [guía de despliegue](../GUIA_DESPLIEGUE.md) y repetir la ejecución tras configurarlos. La prueba automatizada de pantallas en emulador ya pasó con una API local y datos ficticios. Siguen pendientes la instalación en un teléfono físico, las operaciones de aceptación en la demo pública, la validación real ante ARCA y la prueba de las cuentas locales en la base del usuario antes de compartir cualquier acceso.



