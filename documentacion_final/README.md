# Documentación de FactuFlash

Carpeta de documentación del repositorio web. La app Android se entrega en otro repositorio y debe tener su propia documentación técnica.

## Documentos de esta carpeta

- [Arquitectura del sistema web](./01_Arquitectura_Web.md): tecnologías verificadas, flujo entre navegador/API/base, almacenamiento de imágenes e infraestructura Docker.
- [Guía para la exposición](./02_Guia_de_Exposicion.md): repaso de los diagramas, recorrido funcional y preguntas frecuentes.
- [Estado de verificación](./03_Estado_de_Verificacion.md): evidencia del repo web, estado del despliegue y puntos que faltan comprobar.

## Diagramas editables

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura de la solución](https://lucid.app/lucidchart/cc532fa1-e889-406e-8858-503d4470fd94/edit?referringApp=chatgpt)
- [Diagrama de componentes](https://lucid.app/lucidchart/c01e5b22-51b1-494c-b285-4c09b73fc06a/edit?referringApp=chatgpt)

Los modelos entidad-relación y de clases son conceptuales; no deben presentarse como una exportación automática del esquema físico. La estructura implementada se consulta en las migraciones de Laravel.

## Separación de repositorios

- **Web y API:** este repositorio.
- **Android:** repositorio independiente, que debe enlazarse desde la entrega una vez que se confirme su URL.

La documentación Android debe describir únicamente lo que se encuentre en ese código: pantallas y operaciones disponibles, consumo de la API, almacenamiento temporal de imágenes, permisos y resultado de compilación del APK.

## Revisión contra la consigna

La lista oficial de entregables debe compararse punto por punto con el informe final antes de cerrar la entrega. No se marca un requisito como cumplido solo porque exista un diagrama o una sección con un título parecido.
