# Cronograma y antecedentes del proyecto

**Período solicitado:** junio–diciembre de 2026  
**Criterio:** se registran fechas que aparecen en el historial de GitHub y en las ejecuciones de integración continua. La falta de un commit en un mes no demuestra que no se haya trabajado; indica que no hay evidencia de ese período en los repositorios consultados.

## Cronograma verificable

| Período | Evidencia disponible |
|---|---|
| Junio–octubre de 2026 | No se encontró en los repositorios actuales un commit fechado en estos meses durante esta revisión. No se asignan tareas ni resultados a este tramo sin otra fuente. |
| 14 de noviembre de 2026 | El repositorio web contiene el commit [“Importación del estado actual de FactuFlash”](https://github.com/roycttic-ux/Factuflash/commit/efe010d8caa0590c31086d87affcd0b81a9a1008). El mensaje registra una importación del estado existente, no permite afirmar cuándo empezó el desarrollo original. |
| 4 de diciembre de 2026 | Se integró en Android la compatibilidad del inicio de sesión con Turnstile mediante el commit [941ab22](https://github.com/roycttic-ux/FactuFlashMovil/commit/941ab22df9e53365215256719b419f0b913d81c3). La [ejecución 24 de Android](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) compiló la app, probó la API con datos locales y recorrió pantallas en un emulador. La [ejecución 3 de web/API](https://github.com/roycttic-ux/Factuflash/actions/runs/47355698323) pasó 108 pruebas, compiló la interfaz y ejecutó migraciones y datos de demostración locales. |
| 4 de diciembre de 2026 | Se actualizaron las guías para separar el alcance web y Android, describir el almacenamiento de imágenes, la infraestructura y los límites comprobados de las pruebas. Los cambios quedaron en sus respectivos repositorios. |

Las pruebas de Actions usan datos ficticios, una API local y claves de prueba. No prueban cuentas reales, una instalación en teléfono físico ni la emisión ante ARCA.

## Antecedente en la cuenta anterior

Está disponible públicamente el repositorio [IIulixesII/Tp_Facturacion](https://github.com/IIulixesII/Tp_Facturacion). Su README lo describe como un sistema PHP para facturar consumo eléctrico, con roles de cliente, cajero y administrador, turnos y soporte. En su historial aparecen, entre otros, commits de mayo y junio de 2025 para vistas/controladores, turnos, base de datos y registro/inicio de sesión ([historial de commits](https://github.com/IIulixesII/Tp_Facturacion/commits/main)).

Ese repositorio es un antecedente del trabajo de facturación, pero su dominio y tecnología no coinciden con la versión actual de FactuFlash (gestión comercial con Vue, Laravel y una app Android independiente). Se conserva como referencia histórica y no se presenta como la misma versión ni se copian sus commits al historial nuevo.

Algunos hitos que aparecen en ese historial:

| Fecha | Commit documentado |
|---|---|
| 13 de mayo de 2025 | [Módulos, vistas, controladores e informe de errores](https://github.com/IIulixesII/Tp_Facturacion/commit/66326d25caa9b02e2256c3bf9d3e8f640386682c). |
| 24–25 de mayo de 2025 | [Prueba de turnos con Ajax y JavaScript](https://github.com/IIulixesII/Tp_Facturacion/commit/ca63d9d8e02d965d9c8529911ee904f7c7f7d042) y [persistencia de turnos en la base](https://github.com/IIulixesII/Tp_Facturacion/commit/7e53f2f083788f695f64a9b9b6b6946cbd1b61ab). |
| 18 de junio de 2025 | [Registro e inicio de sesión con roles](https://github.com/IIulixesII/Tp_Facturacion/commit/b3d62e95ec200564d7009368e38645fbb7d7b772). |
| 23 de junio de 2025 | [Actualización del esquema SQL](https://github.com/IIulixesII/Tp_Facturacion/commit/b1d9229b00bff8c857e6e50494c3ef5e1c3c05b1) y [ajuste del inicio de sesión](https://github.com/IIulixesII/Tp_Facturacion/commit/28ba921c1835f44ca6b35196b477e539bf8a4a33). |
| 25 de junio de 2025 | [Cambios en registro, controlador de usuario y encabezado](https://github.com/IIulixesII/Tp_Facturacion/commit/6de76b1592ff9647e28091573005a34c3bc6c8c3). |

## Qué falta para reconstruir el período sin evidencia

Si existe una bitácora, entrega de cursada, captura o fecha de avance entre junio y octubre de 2026, se puede agregar como fuente identificada. Hasta entonces, el cronograma deja ese período sin adjudicar tareas.