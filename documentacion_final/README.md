# Documentación de FactuFlash

Índice de la documentación técnica y de evaluación. El sistema web y la app Android están en repositorios independientes.

## Documentos

- [Informe técnico del sistema](../Propuesta_Sistema_Facturacion.md): alcance funcional contrastado con el código.
- [Guía de despliegue web](../GUIA_DESPLIEGUE.md): servicios y puesta en marcha.
- [README web](../README.md): instalación local y validación automática.
- [Arquitectura, almacenamiento e infraestructura](./01_Arquitectura_Web.md).
- [Guía para la exposición](./02_Guia_de_Exposicion.md).
- [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md).
- [Estado técnico de Android](./04_Estado_Tecnico_Android.md).
- [README técnico de Android](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/README.md).
- [Guía Android y validación](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/docs/VALIDACION.md).

## Repositorios y APK

- **Web y API:** [roycttic-ux/Factuflash](https://github.com/roycttic-ux/Factuflash).
- **Android:** [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil).
- **APK actualizado:** artefacto `apk-y-pruebas-factuflash-movil` de la [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Incluye el APK y los informes de la prueba en emulador. Vence el 3 de enero de 2027.
- El APK guardado en `releases/` es anterior al cambio de Turnstile y no se debe usar para demostrar el acceso actual.

## Validación automática

- **Web y API:** [ejecución 3](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323). Pasó 108 pruebas de Laravel (430 aserciones), compiló la interfaz y ejecutó migraciones y seeder local.
- **Android:** [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Compiló la app, comprobó el acceso y las consultas de API con una base local temporal y ejecutó pruebas instrumentadas de interfaz en emulador.

Las pruebas automáticas usan datos ficticios y claves de prueba. No equivalen a una prueba de producción ni a una revisión en teléfono físico.

## Diagramas editables en Lucid

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura corregida](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes corregidos](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

Los diagramas ER y de clases son conceptuales. Para conocer las tablas instaladas se consultan las migraciones de Laravel. Para la exposición, usá los diagramas de arquitectura y componentes corregidos.

## Consigna y pendientes

La lista oficial de entregables se cotejó con los documentos del proyecto. El archivo [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md) registra qué quedó probado y qué falta. La exportación PDF final no está guardada en este repositorio; los documentos fuente están en Markdown.