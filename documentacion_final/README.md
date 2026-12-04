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
- **APK publicado en `main`:** [descarga](https://raw.githubusercontent.com/roycttic-ux/FactuFlashMovil/main/releases/FactuFlash-Movil-debug-es-2026-12-04.apk). Es anterior al cambio de acceso con Turnstile.
- **APK actualizado:** [artefacto de la ejecución 22](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559). Ese artefacto corresponde al cambio integrado en `main` e incluye el APK y los informes de compilación; vence el 3 de enero de 2027.

La ejecución 22 de `main` compiló la app, pasó las pruebas unitarias y lint y comprobó el inicio de sesión y las consultas de la API con una cuenta ficticia y una base SQLite temporal. El APK aún no se instaló ni probó visualmente en un dispositivo.

## Validación automática

- **Web y API:** [ejecución 1](https://github.com/roycttic-ux/Factuflash/actions/runs/47355406721). Pasó 108 pruebas de Laravel, compiló la interfaz para producción y ejecutó el seeder de demostración local.
- **Android:** [ejecución 22](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47352403559). Compiló la app, pasó pruebas unitarias y lint, comprobó login/API y generó el APK actualizado. La interfaz móvil aún requiere una prueba manual.

## Diagramas editables en Lucid

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura corregida](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes corregidos](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

Los modelos entidad-relación y de clases son conceptuales. Para describir las tablas instaladas se consultan las migraciones de Laravel. Las versiones antiguas de arquitectura y componentes se conservan como material histórico; usar los dos enlaces corregidos de arriba.

## Revisión de la consigna

La lista oficial de entregables se cotejó punto por punto con la documentación local. El estado de cada requisito, su evidencia y lo que todavía necesita una prueba o aprobación se resume en [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md). Un artefacto disponible no equivale por sí solo a una prueba aprobada.
