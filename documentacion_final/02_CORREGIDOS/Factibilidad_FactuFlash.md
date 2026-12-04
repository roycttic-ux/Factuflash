# Análisis de factibilidad — FactuFlash

Este análisis estima qué puede concluirse con el código y la documentación actuales. No inventa importes, plazos de trabajo ya realizados ni acuerdos comerciales.

| Dimensión | Evidencia | Evaluación actual | Qué falta para cerrar |
|---|---|---|---|
| Técnica | Frontend Vue 3/TypeScript compila con Vite; API Laravel 12/PHP 8.2; Android Java compila con Gradle/JDK 21; Docker declara MySQL 8.0 y Nginx. | **Factible técnicamente para una demostración controlada.** El build web y la compilación Android terminaron bien en la máquina local. | Prueba de extremo a extremo contra una instalación disponible, validación Android en dispositivo y ajuste del despliegue/certificado TLS. |
| Operativa | Hay pantallas web para facturas, productos, clientes, panel y administración; Android consulta panel/listas. Una entrevista registrada describe trabajo con AFIP y planillas. | **Parcialmente evaluable.** El flujo principal puede demostrarse si existen cuenta y datos de evaluación. | Validar con usuarios, documentar perfiles y entregar cuentas temporales; la portada pública respondió HTTP 200, pero no se probaron el acceso autenticado ni sus operaciones. |
| Económica | No se encontró una estimación de infraestructura, soporte, certificados, pagos ni precio de venta respaldada por cotizaciones. | **Indeterminada.** No corresponde afirmar ahorro, rentabilidad o costo total. | Pedir cotizaciones con fecha, definir supuestos de uso/usuarios y elaborar escenarios de costo. |
| Legal/fiscal | El backend contiene integración ARCA/WSFE; el informe no tiene evidencia de una autorización productiva real. | **Condicionada.** No debe usarse para afirmar cumplimiento fiscal productivo sin validación vigente y configuración correcta. | Confirmar alcance fiscal con documentación oficial y realizar pruebas autorizadas en homologación; producción solo con aprobación y evidencia. |
| Plazos | Existe una planificación retrospectiva estimada de junio a diciembre de 2026 y una propuesta de cierre de 15 días. | **No validada como histórico.** | Comparar con commits, registros y disponibilidad real; el cronograma futuro requiere confirmar fecha de entrega y tutor. |

## Conclusión provisional

El código permite continuar con una defensa académica que muestre la arquitectura y los flujos implementados, siempre que se explique el alcance y se use un entorno controlado. La factibilidad comercial y la operación fiscal productiva quedan abiertas porque faltan costos, validación con usuarios suficiente y evidencia de emisión real. Esta conclusión debe actualizarse cuando se pruebe la demo y el tutor revise el alcance.
