# Documentación de FactuFlash

Índice de la documentación del sistema web y móvil. Los dos proyectos se mantienen en repositorios separados.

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
- **APK de evaluación:** [descargar FactuFlash-Movil-debug.apk](https://github.com/roycttic-ux/FactuFlashMovil/releases/download/debug-2026-12-04/FactuFlash-Movil-debug.apk) · [versión y notas](https://github.com/roycttic-ux/FactuFlashMovil/releases/tag/debug-2026-12-04).

El APK es una compilación de depuración para evaluación, no una versión de tienda ni una distribución firmada. La compilación se verificó con Gradle; la instalación y prueba visual en un teléfono o emulador siguen pendientes.

## Diagramas editables

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura de la solución](https://lucid.app/lucidchart/cc532fa1-e889-406e-8858-503d4470fd94/edit?referringApp=chatgpt)
- [Diagrama de componentes](https://lucid.app/lucidchart/c01e5b22-51b1-494c-b285-4c09b73fc06a/edit?referringApp=chatgpt)

Los modelos entidad-relación y de clases son conceptuales. Para describir las tablas instaladas se consultan las migraciones de Laravel.

## Revisión de la consigna

La lista oficial de entregables debe compararse punto por punto con el informe final. No se da un requisito por cumplido solo porque exista un diagrama o una sección con un título parecido. El estado de esa comparación y los puntos que todavía requieren una comprobación están en [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md).
