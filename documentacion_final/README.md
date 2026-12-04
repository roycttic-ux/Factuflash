# Documentación de FactuFlash

Índice de la documentación del proyecto web. El proyecto Android se mantiene en un repositorio aparte.

## Documentos técnicos

- [Informe técnico actualizado](../Propuesta_Sistema_Facturacion.md): funciones y límites contrastados con el código.
- [Guía de despliegue web](../GUIA_DESPLIEGUE.md): servicios Docker y puesta en marcha.
- [README del proyecto](../README.md): instalación local y preparación para la evaluación.
- [Arquitectura web, almacenamiento e infraestructura](./01_Arquitectura_Web.md).
- [Guía para la exposición](./02_Guia_de_Exposicion.md).
- [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md).

## Diagramas editables

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura de la solución](https://lucid.app/lucidchart/cc532fa1-e889-406e-8858-503d4470fd94/edit?referringApp=chatgpt)
- [Diagrama de componentes](https://lucid.app/lucidchart/c01e5b22-51b1-494c-b285-4c09b73fc06a/edit?referringApp=chatgpt)

Los modelos entidad-relación y de clases son conceptuales. Para describir las tablas instaladas se consultan las migraciones de Laravel.

## Separación de repositorios

- **Web y API:** este repositorio.
- **Android:** proyecto independiente. La URL y su documentación técnica se agregarán cuando se confirme el repositorio correcto.

No se atribuyen funciones ni rutas de almacenamiento al móvil hasta revisar su código.

## Revisión de la consigna

La lista oficial de entregables debe compararse punto por punto con el informe final antes de cerrar la entrega. La revisión de esa lista sigue pendiente; no se da un requisito por cumplido solo porque exista un diagrama o una sección con un título parecido.
