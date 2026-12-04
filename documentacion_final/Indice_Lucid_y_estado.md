# FactuFlash — índice de diagramas y estado del final

**Revisión:** 4 de diciembre de 2026. **Alumno:** Ulises Roig. **Equipo:** proyecto individual. **Correo institucional:** ulises.roig@davinci.edu.ar.

La lista de entregables de Da Vinci se conserva en `00_CONSIGNAS`. El estado completo, con evidencia y pendientes, está en `02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md`.

## Repositorios y producto

- **Web y API:** [roycttic-ux/Factuflash](https://github.com/roycttic-ux/Factuflash).
- **Android:** [repositorio independiente en GitHub](https://github.com/roycttic-ux/FactuFlashMovil), rama `main`.
- **APK de depuración:** [descarga de FactuFlash-Movil-debug-es-2026-12-04.apk](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). La publicación es de evaluación y depuración; no es una versión firmada para tienda y CI completó una prueba de interfaz en emulador con API local; falta teléfono físico.
- **Demo web:** la portada `https://factuflash.com.ar` respondió HTTP 200 el 4 de diciembre de 2026 y mostró “FactuFlash · Tu negocio, en orden”. Falta probar el inicio de sesión y los flujos internos.
- **Imágenes web:** Laravel las guarda en el disco público, bajo `storage/app/public/products/` y `storage/app/public/logos/`; en Docker persisten en el volumen `api_storage`. Android no implementa carga de fotos.

## Diagramas editables en Lucid

- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo entidad-relación conceptual en Lucid — versión pendiente de sincronizar](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

Los archivos `.drawio` están en `03_DIAGRAMAS`. Para arquitectura y componentes, usar las versiones corregidas enlazadas arriba; las versiones anteriores son material de trabajo. El DER parcial en `.drawio` ya refleja las tablas y relaciones principales cotejadas con migraciones. El documento ER enlazado en Lucid conserva la versión conceptual anterior y falta sincronizarlo; el modelo de clases también es conceptual.

## Cronograma

- [Cronología verificable de junio a diciembre de 2026](https://lucid.app/lucidchart/93380cd3-886e-44c8-bfe2-4c362179a4f0/edit?referringApp=chatgpt)

`03_DIAGRAMAS/Cronograma_Historico_Estimado_Junio_Diciembre_2026.drawio` muestra el intervalo junio–diciembre de 2026 con hitos verificables y el vacío de evidencia entre junio y octubre. No asigna tareas a fechas sin respaldo. `06_Cronograma_15_dias.drawio` es una planificación relativa para el cierre, no evidencia de trabajo ya realizado.

## Documento único

`04_PDF_FINAL_BORRADOR/main.tex` es la fuente del paquete unificado. El PDF publicado integra los anexos preparados, pero debe regenerarse para incluir el DER actualizado y revisarse de nuevo. Se mantiene como borrador hasta completar las pruebas y recibir revisión/aprobación del tutor. La documentación del proyecto tiene una URL pública en el repositorio web: [carpeta documentacion_final](https://github.com/roycttic-ux/Factuflash/tree/main/documentacion_final). La portada web respondió HTTP 200; los flujos con sesión y las cuentas temporales de evaluación siguen sin validarse.
