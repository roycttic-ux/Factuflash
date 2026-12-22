# Guía oral — Modelos Estratégicos de Negocios

**Aplicada al proyecto FactuFlash**

**Preparación:** diciembre de 2026

## Qué evalúa el final

La consigna indica coloquio oral de hasta 120 minutos sobre los contenidos de la materia y la presentación/defensa de un plan de negocios completo para una app. Los ejes de defensa de FactuFlash son: presentación general, entorno y FODA; investigación de mercado con números verificables; Canvas; análisis económico y mínimo viable; marketing. También pueden preguntar consumidor, mercado, demanda, segmentación, investigación, creación de valor, contratos informáticos, propiedad intelectual, gestión de proyectos y evaluación de oportunidades.

## Presentación de 90 segundos

> FactuFlash es un sistema web pensado para comercios pequeños que necesitan organizar productos, clientes, stock y facturas. La web concentra esas tareas y la aplicación Android permite consultar el panel y los registros desde el teléfono. El proyecto propone una suscripción mensual o anual y busca facilitar la gestión diaria. La encuesta disponible tiene cinco respuestas y se usa solo como evidencia exploratoria; no permite representar a todos los comercios ni validar el precio. La versión web está desplegada y hay una app Android compilable. Antes de afirmar que es un negocio validado, faltan pruebas de aceptación con comercios, confirmar los costos reales, validar cobros y documentar la emisión productiva ante ARCA.

No memorices la respuesta palabra por palabra: usala para mantener claros el problema, el producto, el cliente, el ingreso y los límites.

## Respuestas cortas sobre el plan

### ¿Qué problema resuelve?

Busca reducir la dispersión entre registros de productos, stock, clientes y facturas. La encuesta de cinco personas muestra cuatro que no usan un sistema de facturación y tres que no llevan control de stock. Es un indicio para investigar, no una medida general del mercado.

### ¿Quién es el cliente objetivo?

Como primera hipótesis, comercios minoristas pequeños de Argentina con productos, stock y necesidad de ordenar facturación. El titular o administrador decide la compra; cajeros pueden operar con permisos. Todavía no hay datos suficientes para limitar el público por edad, rubro o ingresos.

### ¿Cuál es la propuesta de valor?

Reunir en la web productos, clientes, stock y facturas, y permitir consultas complementarias desde Android. El ahorro de tiempo y de errores es un beneficio esperado que hay que medir en pruebas; no lo presentes como resultado demostrado.

### ¿Qué muestra la investigación de mercado?

Hay cinco respuestas verificadas del 2/10/2025, elegidas por un método no probabilístico: cuatro no usan sistema de facturación, tres no controlan stock y tres no actualizan automáticamente el precio según el dólar. Una respuesta dice que sí usa sistema, pero las cinco respuestas sobre forma de adquisición dicen “No tengo”; se informa la contradicción. Los precios que escribieron no son comparables y no se promedian. También hay un resumen secundario de una entrevista, pero no se recuperó su fuente primaria.

### ¿Qué conclusión se puede sacar de esos datos?

Que existe una señal inicial de necesidades posibles entre esas cinco personas. No se puede estimar cuántos comercios contratarían el sistema ni extrapolar porcentajes a todo el mercado.

### ¿Cómo se segmenta y elige el mercado meta?

Se puede segmentar por geografía, tamaño del comercio, actividad y necesidad operativa. Para el piloto se eligen comercios pequeños con catálogo y stock, con el titular involucrado. Es una decisión inicial para poder probar con pocos participantes, no una afirmación de que todos los comercios necesiten FactuFlash.

### ¿Qué ofrece frente a los competidores?

Alegra y Contabilium publican sistemas en la nube con facturación y gestión. Contabilium presenta un ERP más amplio; Alegra ofrece planes por cantidad de facturas y usuarios. FactuFlash propone un alcance más acotado y una app Android de consulta. No se afirma superioridad: falta probar facilidad de uso, soporte, calidad y disposición a pagar.

### ¿Cómo genera ingresos?

El sitio publica una prueba de siete días, un precio mensual de $20.000 y un anual de $240.000. Ese precio anual equivale a doce meses y no muestra descuento. El código contempla suscripciones vinculadas a Mercado Pago, pero no se cuentan ingresos hasta tener cobros confirmados. La encuesta no valida el precio.

### ¿Cómo se calcula el mínimo viable económico?

Se suman costos fijos mensuales y se dividen por la contribución mensual de cada cuenta paga:

**Cuentas de equilibrio = techo [costos fijos / (precio neto por cuenta − costo variable por cuenta)].**

Con el precio publicado, antes de comisiones e impuestos, el máximo aporte es $20.000 por cuenta. Si el costo variable fuera 5% como supuesto de sensibilidad, aporta $19.000. Con un costo fijo supuesto de $500.000 se necesitarían 27 cuentas (`ceil(500.000 / 19.000)`). Este es un ejemplo matemático; falta reemplazar el costo fijo y la comisión por facturas y condiciones reales del VPS, dominio, pagos, impuestos y mantenimiento.

### ¿Qué incluye el Canvas?

Los nueve bloques son segmentos, propuesta de valor, canales, relación con clientes, ingresos, recursos clave, actividades clave, socios clave y costos. En FactuFlash: el usuario inicial propuesto es el comercio pequeño; la web + Android de consulta son la oferta; landing/demo son canales; suscripción es ingreso; código, API y VPS son recursos; desarrollo, seguridad y soporte son actividades; ARCA, Mercado Pago, Cloudflare y hosting son dependencias; VPS, dominio, mantenimiento, pagos y soporte son costos.

### ¿Qué es el macro y microambiente?

El microambiente reúne actores cercanos: clientes, competidores, proveedores, canales y equipo. El macroambiente son fuerzas externas; se puede ordenar con PESTEL: política/legal, economía, sociedad, tecnología, ambiente y factores legales. En FactuFlash importan cambios fiscales, inflación, privacidad, conectividad y disponibilidad de APIs.

### ¿Qué es FODA y qué estrategia propone?

FODA ordena factores internos (fortalezas y debilidades) y externos (oportunidades y amenazas). Una acción razonable es usar la fortaleza web + móvil para pilotear con pocos comercios, mientras se reducen debilidades de evidencia y soporte. Las oportunidades y amenazas del documento son hipótesis, no resultados del estudio.

### ¿Qué es una estrategia para generar valor?

Es un conjunto coordinado de decisiones que resuelve una necesidad mejor para el segmento elegido. En FactuFlash se prioriza centralizar datos operativos y facilitar consultas móviles. La estrategia evita prometer módulos no implementados y valida primero las tareas más frecuentes con clientes piloto.

## Conceptos de la materia

| Tema | Definición simple | Aplicación al caso |
|---|---|---|
| Consumidor y comportamiento | Cómo reconoce una necesidad, busca opciones, decide, usa y evalúa una solución | El comerciante evalúa precio, facilidad, confianza fiscal, soporte y esfuerzo de migrar |
| Mercado | Interacción entre oferentes y compradores alrededor de una necesidad, con condiciones, alternativas y reglas | Comercios con necesidad de gestión; compiten software, planillas y portales fiscales |
| Demanda | Cantidad de una solución que un grupo quiere y puede adquirir bajo ciertas condiciones | No está medida para FactuFlash; la intención de pago del formulario no es comparable |
| Competencia | Alternativas que resuelven igual o parcialmente la necesidad | Alegra, Contabilium, registros manuales y otras soluciones |
| Segmentación | División del mercado en grupos con características o necesidades parecidas | Tamaño, actividad, ubicación y necesidad de stock/facturación |
| Mercado meta | Segmento que una organización decide atender primero | Comercios pequeños con productos y control de existencias, como hipótesis |
| Investigación de mercados | Proceso sistemático para reducir incertidumbre sobre clientes, demanda y alternativas | Definir pregunta, método, muestra, recolectar, analizar, informar límites y decidir |
| Oportunidad de negocio | Necesidad concreta atendible con valor para un cliente y posibilidad de sostenerse | FactuFlash es una oportunidad a validar; todavía no hay ventas ni costos completos |
| Modelo de negocio | Forma en que se crea, entrega y captura valor | Suscripción propuesta para web + consultas Android |
| Canvas | Herramienta visual de nueve bloques que resume un modelo de negocio | El Canvas completo está en el plan de negocios |
| Proyecto | Trabajo temporal con objetivo, alcance, recursos, plazo y resultado definido | Construcción, prueba y documentación de FactuFlash |

## Contratos informáticos y propiedad intelectual

Un contrato informático regula derechos y obligaciones relacionados con software o servicios tecnológicos. Tipos que pueden aparecer en el caso: licencia de uso, suscripción SaaS, desarrollo a medida, mantenimiento/soporte, hosting, confidencialidad y tratamiento de datos. En un SaaS deben quedar claros precio, duración, renovación, cancelación, disponibilidad, soporte, protección de datos, copias y límites de responsabilidad.

La propiedad intelectual protege la obra de software; no es lo mismo que registrar una marca. En Argentina la Ley 11.723 incluye los programas de computación fuente y objeto. La DNDA ofrece un trámite de registro para software publicado. El nombre y logo FactuFlash se pueden buscar y tramitar por separado ante el INPI. No afirmes que el código o la marca ya están registrados sin verificar un certificado o expediente.

## Gestión del proyecto

La gestión de proyectos organiza inicio, planificación, ejecución, seguimiento/control y cierre. FactuFlash usa requisitos, casos de uso, Gantt, diagramas, Git, integración continua y pruebas. El Gantt disponible reconstruye fechas de manera estimada; no equivale a una bitácora comprobada. En el cierre se debe cotejar cada entregable, guardar evidencia de pruebas y dejar claros los pendientes.

## Preguntas probables y forma de responder

1. **¿Por qué eligió ese segmento?** Porque se alinea con las funciones de productos, stock y facturas; la encuesta es pequeña, así que se validará con un piloto.
2. **¿Qué dato demuestra que hay demanda?** No hay un dato que demuestre demanda suficiente. Hay cinco respuestas exploratorias y contexto oficial de MiPyMEs, que no equivale al mercado potencial del producto.
3. **¿Por qué el precio es $20.000?** Es el precio publicado por el proyecto. La encuesta no lo validó; hay que comparar costos, competencia y disposición a pagar en el piloto.
4. **¿Cómo sabe que el producto agrega valor?** La propuesta es integrar gestión web y consulta Android. El valor debe medirse observando tiempo, errores y satisfacción en tareas reales.
5. **¿Qué pasa si suben los costos?** Se revisan tarifas, costos y margen periódicamente; antes de prometer estabilidad hay que actualizar las hipótesis de costo.
6. **¿La app móvil factura?** No. El Android actual se limita a consultas; la gestión y emisión se describen desde la web y el alcance fiscal productivo está pendiente de validar.
7. **¿Está validado ante ARCA y Mercado Pago?** El código contiene integraciones, pero una integración en el código no prueba una operación productiva. Se necesitan comprobantes o registros de pruebas autorizadas.
8. **¿Está validado el negocio?** No. Hay un producto demostrable y un modelo de suscripción propuesto; faltan clientes pagos, costos reales y validación de retención.
9. **¿Qué haría primero con inversión limitada?** Un piloto pequeño, soporte controlado, prueba de tareas y medición de costos antes de sumar funciones o invertir en publicidad.
10. **¿Cómo protege el software?** Mantener autoría y versiones en repositorios controlados; evaluar el registro de software ante DNDA y buscar/registrar la marca ante INPI. Revisar derechos de dependencias y contratos.

## Plan de estudio de cuatro días

| Día | Objetivo | Práctica |
|---|---|---|
| 1 | Dominar el proyecto, pitch, cliente, problema y Canvas | Exponer el pitch en 90 segundos y explicar los nueve bloques sin leer |
| 2 | Dominar investigación, segmentación, competencia, demanda y FODA | Defender los cinco resultados y explicar por qué no son representativos |
| 3 | Dominar precio, costos, punto de equilibrio, marketing, contratos e IP | Resolver el ejemplo del equilibrio y enumerar qué costo real falta |
| 4 | Simular el coloquio | Contestar preguntas al azar en voz alta; por cada respuesta decir qué es dato, qué es hipótesis y qué está pendiente |

### Regla para responder bajo presión

Ordená cada respuesta así: **concepto → ejemplo de FactuFlash → evidencia disponible → límite o siguiente validación**. Si un dato no está comprobado, decilo con claridad y explicá cómo lo medirías. Esa respuesta demuestra criterio, no falta de preparación.

## Fuentes

- Consigna del examen final de Modelos Estratégicos, PDF provisto por el estudiante el 11/12/2026; se conserva localmente y no se incluye en el repositorio público.
- [Plan de negocios de FactuFlash](Plan_de_Negocios_FactuFlash.md).
- [Informe de relevamiento de usuarios](Informe_de_Relevamiento_FactuFlash.md).
- [Ley 11.723, texto actualizado](https://www.argentina.gob.ar/normativa/nacional/42755/actualizacion).
- [DNDA, registro de software publicado](https://www.argentina.gob.ar/servicio/registrar-un-software-puesto-en-conocimiento-publico).
- [INPI, registrar una marca](https://www.argentina.gob.ar/inpi/marcas/registrar-una-marca).
