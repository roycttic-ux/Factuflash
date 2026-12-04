# Documentación de FactuFlash

Índice de la documentación del sistema web y móvil. La web/API y la aplicación Android se mantienen en repositorios separados.

## Documentos técnicos

- [Informe técnico actualizado](../Propuesta_Sistema_Facturacion.md): funciones y límites contrastados con el código.
- [Guía de despliegue web](../GUIA_DESPLIEGUE.md): servicios Docker y puesta en marcha.
- [README del proyecto web](../README.md): instalación local y preparación para la evaluación.
- [Arquitectura web y Android, almacenamiento e infraestructura](./01_Arquitectura_Web.md).
- [Guía para la exposición](./02_Guia_de_Exposicion.md).
- [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md).
- [Estado técnico de Android](./04_Estado_Tecnico_Android.md).
- [README técnico de Android](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/README.md).

## Repositorios y APK

- **Web y API:** [roycttic-ux/Factuflash](https://github.com/roycttic-ux/Factuflash).
- **Android:** [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil).
- **APK de evaluación en español:** [descarga directa]( https://raw.githubusercontent.com/roycttic-ux/FactuFlashMovil/main/releases/FactuFlash-Movil-debug-es-2026-12-04.apk ) · [commit que la publica](https://github.com/roycttic-ux/FactuFlashMovil/commit/c691558). SHA-256: `1bd8beb11c5eed1b1dd2120bf2b332028c8e6feaf420e3f837a152d215f71663`.

El APK es una compilación de depuración para evaluación, no una versión de tienda ni una distribución firmada. Gradle completó compilación, pruebas unitarias y lint. La descarga coincide con la copia local; falta instalarla y probarla en un teléfono o emulador.

## Diagramas editables en Lucid

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura corregida](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes corregidos](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

Los modelos entidad-relación y de clases son conceptuales. Para describir las tablas instaladas se consultan las migraciones de Laravel. Las versiones antiguas de arquitectura y componentes se conservan como material histórico; usar los dos enlaces corregidos de arriba.

## Revisión de la consigna

La lista oficial de entregables se cotejó punto por punto con la documentación local. El estado de cada requisito, su evidencia y lo que todavía necesita una prueba o aprobación se resume en [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md). Un artefacto disponible no equivale por sí solo a una prueba aprobada.
