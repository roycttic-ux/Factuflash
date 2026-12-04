# Documentación de FactuFlash

Índice del material técnico y de evaluación. Web/API y Android se mantienen en repositorios independientes.

## Documentos incluidos

- [Portada del informe](./00_Portada.md).
- [Informe técnico del sistema](../Propuesta_Sistema_Facturacion.md).
- [Arquitectura, almacenamiento e infraestructura](./01_Arquitectura_Web.md).
- [Guía de estudio y exposición](./02_Guia_de_Exposicion.md).
- [Cronograma y antecedentes](./05_Cronograma_y_Antecedentes.md).
- [Estado de verificación y pendientes](./03_Estado_de_Verificacion.md).
- [Estado técnico de Android](./04_Estado_Tecnico_Android.md).
- [Guía de despliegue web](../GUIA_DESPLIEGUE.md).
- [README web](../README.md).
- [README de Android](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/README.md).
- [Guía de validación Android](https://github.com/roycttic-ux/FactuFlashMovil/blob/main/docs/VALIDACION.md).

## PDF final

El archivo [FactuFlash_Proyecto_Final.pdf](./FactuFlash_Proyecto_Final.pdf) se genera desde estas fuentes mediante el flujo [Generar informe PDF](../.github/workflows/generar-pdf.yml). La generación y el commit del PDF quedan registrados en GitHub Actions.

## Repositorios y APK

- **Web y API:** [roycttic-ux/Factuflash](https://github.com/roycttic-ux/Factuflash).
- **Android:** [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil).
- **APK actualizado:** artefacto `apk-y-pruebas-factuflash-movil` de la [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Incluye el APK y los informes de la prueba en emulador. Vence el 3 de enero de 2027.
- El APK guardado en `releases/` es anterior al cambio de Turnstile; no se debe usar para demostrar el acceso actual.

## Pruebas automatizadas registradas

- **Web y API:** [ejecución 3](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323). Pasó 108 pruebas de Laravel (430 aserciones), compiló la interfaz y ejecutó migraciones y seeder local.
- **Android:** [ejecución 24](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Compiló la app, probó el acceso y consultas de API con datos locales y recorrió pantallas en un emulador.

Las pruebas usan datos ficticios, una API local y claves de prueba. No prueban cuentas reales, un teléfono físico ni la emisión ante ARCA.

## Diagramas editables en Lucid

- [Modelo entidad-relación conceptual](https://lucid.app/lucidchart/c5b78f5f-0a4f-44fa-abd3-2ac1d89fb2e3/edit?referringApp=chatgpt)
- [Casos de uso](https://lucid.app/lucidchart/e96eefb3-3802-4acd-b6ef-fa5ca604a23b/edit?referringApp=chatgpt)
- [Modelo de clases conceptual](https://lucid.app/lucidchart/e12f5028-52ec-46f9-a5e0-e7c092377dfb/edit?referringApp=chatgpt)
- [Arquitectura corregida](https://lucid.app/lucidchart/e95391ca-51bd-4768-853c-1e1026999949/edit?referringApp=chatgpt)
- [Componentes corregidos](https://lucid.app/lucidchart/f18479e3-031a-4ec1-bc26-46be0a0a425c/edit?referringApp=chatgpt)

Los diagramas ER y de clases son conceptuales. Para conocer el esquema instalado se revisan las migraciones vigentes de Laravel.

## Antecedente histórico

El repositorio público [IIulixesII/Tp_Facturacion](https://github.com/IIulixesII/Tp_Facturacion) se describe como un sistema PHP de facturación de electricidad. El cronograma explica su relación y por qué no se confunde con la versión actual de FactuFlash.

La lista institucional de entregables se cotejó con estas fuentes; el estado y las pruebas faltantes están en [Estado de verificación](./03_Estado_de_Verificacion.md).
