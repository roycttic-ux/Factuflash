# Diagramas de FactuFlash en Lucid

En Lucid están los modelos que conviene usar como referencia actual. Los dos diagramas ER se generaron desde las migraciones revisadas de la API y están divididos para que se lean mejor:

- [ER de facturación: usuarios, productos, destinatarios, facturas, renglones, pagos y terminales](https://lucid.app/lucidchart/c6c3d0ab-9474-4246-b540-90dbf4d6fac5/edit?referringApp=chatgpt)
- [ER de configuración, suscripciones y envíos fiscales](https://lucid.app/lucidchart/a201228c-ff6d-46c7-a182-af5c6f005b00/edit?referringApp=chatgpt)

Los identificadores de tabla y campo se conservan como están en la base de datos; las descripciones se presentan en español. El ER anterior [sigue disponible como versión conceptual histórica](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt), pero no representa el esquema vigente. Los archivos draw.io locales son editables aparte y pueden diferir de estos modelos.

Otros diagramas Lucid:

- [Casos de uso (alcance real web, API y Android)](https://lucid.app/lucidchart/8685ba31-2985-4b88-a1c6-2944802aba16/edit?referringApp=chatgpt) — creado con actores y operaciones contrastados con la implementación. El modelo incluye administración de usuarios, el ajuste de precios por inflación con ArgentinaDatos y otros servicios externos. Android inicia sesión y consulta; no emite facturas. El diagrama anterior [queda como referencia histórica](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt).
- [Clases conceptuales](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

El diagrama nuevo de casos de uso se cotejó con el alcance implementado. Los modelos de clases, arquitectura y componentes conservan carácter conceptual o de diseño y deben explicarse con las aclaraciones de Estado_Documentacion_Diagramas.md. Las variantes locales, wireframes, interfaces y cronogramas se enumeran en LEER_PRIMERO_Version_Desde_Cero.md.
