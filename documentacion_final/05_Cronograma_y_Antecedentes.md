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

## Qué falta para reconstruir el período sin evidencia

Si existe una bitácora, entrega de cursada, captura o fecha de avance entre junio y octubre de 2026, se puede agregar como fuente identificada. Hasta entonces, el cronograma deja ese período sin adjudicar tareas.