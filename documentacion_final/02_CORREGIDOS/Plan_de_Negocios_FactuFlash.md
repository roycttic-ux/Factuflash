# Plan de negocios de FactuFlash

**Autor:** Ulises Roig

**Materia:** Modelos Estratégicos de Negocios

**Revisión:** 11 de diciembre de 2026

**Estado:** propuesta académica basada en el producto disponible; investigación de mercado exploratoria y análisis económico sujeto a confirmar costos reales.

## Resumen ejecutivo

FactuFlash es un sistema web para que pequeños comercios organicen productos, clientes, stock y facturas desde un mismo lugar. Una aplicación Android complementa la web con consultas de panel, productos, clientes y facturas. La propuesta busca reducir la dispersión de información y facilitar el seguimiento cotidiano del negocio.

El modelo previsto es de suscripción. El sitio publica una prueba de siete días, un plan mensual de $20.000 y uno anual de $240.000. El código contempla operaciones de suscripción conectadas con Mercado Pago, pero el cobro real y la aceptación de usuarios todavía deben validarse antes de afirmar que el negocio está funcionando comercialmente.

FactuFlash se encuentra en etapa de producto demostrable, no de negocio validado. Hay cinco respuestas de una encuesta histórica, un resumen secundario de una entrevista, un análisis exploratorio de competidores, código web y Android, y una demo web desplegada. La muestra no es representativa, no hay ventas verificadas ni cotizaciones de costos en la documentación, y la emisión fiscal productiva ante ARCA no se considera validada.

## Presentación del proyecto

### Elevator pitch

FactuFlash ayuda a comercios pequeños a reunir productos, clientes, stock y facturas en una aplicación web. Desde el teléfono, el comerciante puede consultar la información principal en Android. La idea es ofrecer una vista ordenada del negocio sin cargar los mismos datos en varias herramientas. La versión actual está preparada para una demostración; la aceptación de usuarios y la operación fiscal real se deben comprobar por separado.

### Problema y oportunidad

Algunos comercios combinan planillas, portales de facturación y registros separados para seguir ventas, productos y clientes. Esa separación puede volver más lenta la consulta de información y dificultar el control del stock. La encuesta histórica es compatible con esa hipótesis: cuatro de cinco personas respondieron que no usan un sistema de facturación y tres de cinco que no llevan control de stock. Por el tamaño y el método de selección, estos conteos describen solo a quienes respondieron; no prueban la frecuencia del problema en el mercado.

### Propuesta de valor

| Necesidad del comercio | Respuesta de FactuFlash | Estado real |
|---|---|---|
| Mantener productos, precios y existencias organizados | Administración web de productos y stock | Implementado en el alcance revisado; requiere aceptación manual |
| Reunir clientes y comprobantes | Gestión web de clientes y facturas | Implementado en el alcance revisado; la emisión fiscal productiva no está validada |
| Consultar información sin estar frente a la computadora | Aplicación Android de consulta | Cliente Android separado; autenticación y recorrido con cuenta real pendientes de validar |
| Entender el estado del negocio | Panel de indicadores web y consulta móvil | Implementado en el alcance revisado; validar cifras con datos de prueba |

La diferenciación planteada es la continuidad entre gestión web y consulta móvil para un comercio pequeño. No se afirma que FactuFlash sea superior a los competidores ni que Android emita facturas: el móvil actual es de consulta.

## Mercado, clientes y entorno

### Segmentación y mercado objetivo inicial

El segmento inicial propuesto son comercios minoristas y emprendimientos pequeños de Argentina que venden productos, mantienen un catálogo y necesitan vincular clientes, stock y facturación. Para un primer piloto se priorizarían negocios con una persona responsable de la administración, pocos usuarios y conectividad habitual. Esta elección es una hipótesis de trabajo; la encuesta disponible no permite definir un perfil demográfico o un rubro dominante.

| Criterio de segmentación | Segmento priorizado | Motivo / límite |
|---|---|---|
| Geográfico | Argentina; primera difusión en el entorno local del proyecto | Reduce el costo de acompañamiento; no implica cobertura comercial nacional validada |
| Tamaño | Micro y pequeños comercios | Se alinea con el alcance actual; requiere entrevistas adicionales |
| Actividad | Venta minorista con productos y control de existencias | El sistema incluye productos y stock; no se selecciona un rubro único con cinco respuestas |
| Necesidad operativa | Centralizar clientes, productos, facturas y consultas | Coincide con el producto y con necesidades mencionadas en el relevamiento exploratorio |
| Usuario y decisor | Dueño/administrador como comprador; cajero como usuario operativo | El sistema incluye roles; validar el flujo real en una prueba de uso |

Como contexto macro, el Registro MiPyME informó 1.880.000 empresas con certificado vigente el 6 de abril de 2026. Esa cifra incluye empresas de distintos tamaños y actividades y no es el mercado direccionable de FactuFlash. No se calcula una cuota potencial multiplicándola por el precio del producto.

### Comportamiento del cliente y demanda

La compra de un sistema de facturación y stock es una decisión de negocio (B2B): normalmente la decide o paga el titular, mientras que cajeros y personal administrativo pueden usarlo. Antes de contratar, un comercio podría priorizar facilidad de uso, confianza en la información fiscal, continuidad del servicio, soporte, migración de datos y previsibilidad del precio. Estos factores son hipótesis que deben comprobarse en entrevistas.

La demanda potencial deriva de obligaciones de gestión y facturación y del interés por reducir tareas manuales. No hay datos suficientes para estimar cuántos comercios contratarían FactuFlash ni qué proporción elegiría el plan publicado. La encuesta no midió intención de compra con una pregunta comparable y sus respuestas abiertas de precio no permiten estimar disposición a pagar.

### Investigación de mercado disponible

**Encuesta:** se verificaron cinco respuestas históricas del 2 de octubre de 2025. La muestra fue pequeña y no probabilística. El formulario solicita nombre y edad, por lo que no se presenta como anónimo; la hoja identificatoria se mantiene privada.

| Pregunta | Resultado descriptivo |
|---|---:|
| ¿Usa un sistema de facturación? | 1 de 5 sí; 4 de 5 no |
| ¿Lleva control de stock? | 2 de 5 sí; 3 de 5 no |
| ¿Actualiza automáticamente el precio según el dólar? | 2 de 5 sí; 3 de 5 no |
| ¿Cuánto pagaría? | No se calcula promedio: respuestas abiertas con formatos ambiguos |

Existe una inconsistencia en el instrumento: una persona respondió que usa un sistema, pero las cinco respuestas sobre cómo lo adquirieron dicen «No tengo». No se corrige por inferencia. El informe de relevamiento conserva el detalle y la limitación.

**Entrevista:** un trabajo anterior conserva un resumen de una entrevista a una persona vinculada a un comercio minorista de productos musicales. El resumen describe el uso de un portal fiscal y planillas, pero no se localizó la fuente primaria con fecha, preguntas o notas. Por eso se usa como antecedente secundario, no como cita textual ni como prueba concluyente.

**Investigación de escritorio:** se compararon páginas oficiales de Contabilium y Alegra. Los planes publicados en diciembre de 2026 muestran rangos de precio y funciones distintas; no constituyen una prueba independiente de calidad. FactuFlash publica $20.000 mensuales o $240.000 anuales. En Alegra se muestran planes mensuales de $5.999 a $29.999 sin IVA, y Contabilium publica planes desde $137.000 más IVA al mes. Las ofertas y precios pueden cambiar; la comparación se limita a lo que cada empresa publica.

**Próxima validación:** recuperar la fuente de entrevista y el método de difusión de la encuesta; luego realizar un piloto breve con comercios que acepten participar. Registrar fecha, perfil anónimo, tareas observadas, errores, tiempo y comentarios. No presentar respuestas nuevas como parte de la encuesta histórica.

### Microambiente

- **Clientes:** titulares de comercios pequeños, administradores y cajeros. El perfil y la prioridad de necesidades aún deben validarse.
- **Competidores:** sistemas de gestión y facturación en la nube como Alegra y Contabilium; también planillas, portales fiscales y otras herramientas ya usadas por cada comercio.
- **Proveedores y aliados:** hosting/VPS, dominio, Cloudflare, Mercado Pago, servicios fiscales de ARCA, consulta de padrón y servicio de datos de inflación. Su disponibilidad, condiciones y costos deben registrarse.
- **Canales:** sitio web y demo pública; Android se propone como canal complementario de consulta. Las tiendas de aplicaciones y la distribución comercial todavía no se deben afirmar como completadas.
- **Capacidades del equipo:** proyecto individual; análisis, desarrollo y mantenimiento dependen principalmente de Ulises. Esto limita la velocidad de soporte y continuidad.

### Macroambiente (PESTEL)

| Factor | Efecto posible en FactuFlash | Respuesta propuesta |
|---|---|---|
| Político/legal | Cambios en reglas fiscales, datos personales, consumo y propiedad intelectual pueden cambiar obligaciones | Mantener documentación de versiones, revisar términos y validar ARCA antes de vender emisión productiva |
| Económico | Inflación y variación de costos pueden afectar hosting, soporte y precio de suscripción | Revisar costos y precios periódicamente; indicar fecha y moneda en cada análisis |
| Social | Los comercios pueden preferir herramientas simples y soporte cercano | Probar tareas reales y usar lenguaje claro; no asumir preferencias sin entrevista |
| Tecnológico | Dependencia de Internet, nube, APIs externas y compatibilidad móvil | Monitoreo, copias de seguridad, control de errores y prueba en teléfonos |
| Ambiental | La disponibilidad de comprobantes digitales puede reducir impresiones de trabajo, aunque no se midió su impacto | Presentarlo como posibilidad, no como beneficio ambiental cuantificado |
| Legal/ético | Se procesan datos comerciales y personales; la encuesta de origen contiene identificadores | Minimizar datos, limitar accesos, proteger respaldos y solicitar consentimiento para nuevas entrevistas |

## Análisis de competencia

| Alternativa | Información pública consultada | Lectura para FactuFlash |
|---|---|---|
| Alegra Argentina | Publica facturación electrónica, uso en nube, soporte y planes mensuales desde $5.999 hasta $29.999 sin IVA | Compite en facturación y gestión para negocios pequeños. FactuFlash no debe afirmar tener el mismo soporte o alcance sin probarlo |
| Contabilium | Publica planes desde $137.000 + IVA por mes; describe facturación, inventario y múltiples funciones de ERP | Tiene un alcance más amplio en los planes descritos. FactuFlash propone un alcance más acotado para simplificar la gestión |
| Planillas + portal fiscal | Alternativa manual o de bajo costo inicial | Puede ser suficiente para comercios con pocas operaciones; cambiar de herramienta implica aprendizaje y migración |

FactuFlash publica un precio mensual de $20.000, cercano al plan Pro de Alegra publicado en $19.999 sin IVA. Esa coincidencia de precio no demuestra equivalencia de prestaciones. El plan anual de FactuFlash equivale a doce pagos mensuales, sin descuento visible. Antes de sostener una ventaja de precio, se deben aclarar impuestos, límites por plan, soporte, cantidad de comprobantes y condiciones comerciales.

### FODA

| Fortalezas | Debilidades |
|---|---|
| La web reúne clientes, productos/stock, facturas, panel y exportaciones | La aplicación Android se limita a consulta |
| Web y Android consumen una API compartida | La investigación de usuarios es reducida y parte de la entrevista solo está respaldada por un resumen |
| Existe una demo web pública y los repositorios están separados | No hay evidencia de ventas, usuarios pagos o retención |
| El proyecto tiene despliegue web y pruebas automatizadas previas | La emisión fiscal productiva de ARCA y los recorridos manuales aún requieren prueba y evidencia |

| Oportunidades (hipótesis) | Amenazas (riesgos a gestionar) |
|---|---|
| Probar con comercios que hoy combinan planillas y facturación | Competidores consolidados con soporte, funciones y marca reconocida |
| Mejorar la experiencia móvil de consulta según comentarios de usuarios | Cambios o interrupciones de ARCA, servicios externos, hosting o conectividad |
| Ofrecer una experiencia simple en español para comercios pequeños | Exposición de información por errores de permisos, credenciales o respaldos |
| Explorar alianzas con contadores y cámaras de comercio | Inflación y costos variables pueden reducir el margen si el precio no se actualiza |

## Modelo de negocio Canvas

| Bloque | FactuFlash |
|---|---|
| **Segmentos de clientes** | Comercios minoristas y emprendimientos pequeños que administran productos, clientes, stock y facturación. Segmento inicial hipotético; priorizar comercios con operación sencilla y titular involucrado. |
| **Propuesta de valor** | Reunir la gestión web de productos, clientes, stock y facturas, con consulta complementaria desde Android. Ahorro de tiempo y reducción de errores son beneficios esperados que deben medirse, no resultados demostrados. |
| **Canales** | Landing y aplicación web pública, contacto comercial directo y demo guiada. Android sirve como canal de consulta. Google Play, publicidad paga y alianzas son opciones futuras, no canales comerciales comprobados. |
| **Relación con clientes** | Prueba de siete días anunciada en el sitio, onboarding guiado, manuales, preguntas frecuentes y soporte por canal a definir. Recopilar comentarios en el piloto con consentimiento. No se promete SLA todavía. |
| **Fuentes de ingresos** | Suscripción mensual publicada en $20.000 o anual en $240.000. El código integra flujo de pago con Mercado Pago; validar cobros reales, impuestos, renovaciones, cancelación y recuperación de pagos antes de contabilizar ingresos. |
| **Recursos clave** | Código web/API y Android, VPS, dominio, base de datos, almacenamiento persistente, conocimientos de desarrollo y una persona responsable del producto. Certificados, credenciales y backups deben permanecer protegidos. |
| **Actividades clave** | Mantener la aplicación, atender incidencias, validar permisos, probar respaldos/restauración, actualizar dependencias, revisar integraciones fiscales y de pago, producir material de ayuda y realizar pruebas con comercios. |
| **Socios clave** | Proveedor de VPS/dominio, Cloudflare, Mercado Pago, ARCA y servicios externos usados por la aplicación. Contadores o asociaciones comerciales son aliados potenciales que aún no están acordados. |
| **Estructura de costos** | VPS/hosting, dominio, almacenamiento y backups; tarifas de cobro; soporte y mantenimiento; horas de desarrollo; comunicaciones y marketing; asesoramiento contable/legal; impuestos y trámites fiscales. Los montos reales no están documentados todavía. |

## Modelo de acceso, precio y economía

### Ingresos publicados

| Modalidad | Precio publicado | Equivalente mensual | Estado |
|---|---:|---:|---|
| Prueba | 7 días | $0 durante el período anunciado | Publicada en el sitio; comprobar alta y vencimiento en demo |
| Mensual | $20.000 por mes | $20.000 | Precio visible en la landing; condiciones impositivas a confirmar |
| Anual | $240.000 por año | $20.000 | Es equivalente a 12 pagos mensuales; no se observa descuento anual |

El precio es una decisión vigente del producto, no un resultado de disposición a pagar. La encuesta existente no permite validarlo. Se recomienda confirmar con el tutor si los valores deben presentarse con o sin IVA y revisar los precios justo antes de la exposición.

### Estructura de costos

**Costos fijos a relevar:** factura del VPS, dominio, almacenamiento y copias de seguridad, herramientas de monitoreo, servicio de correo, contabilidad, cumplimiento fiscal y horas mensuales de mantenimiento. El VPS actual aloja más de un sitio; para evaluar FactuFlash se debe asignar un costo proporcional o cotizar un entorno dedicado.

**Costos variables a relevar:** comisión por cobro de Mercado Pago según medio y plazo de acreditación, soporte por cuenta, almacenamiento/tráfico, devoluciones y costos fiscales asociados a cada ingreso. No se fija una comisión porque depende de las condiciones reales de la cuenta.

**Costo de trabajo:** aunque Ulises realice el desarrollo, el tiempo tiene un costo económico. Se debe estimar cantidad de horas de mantenimiento mensual y valor horario; no se considera cero por ser un proyecto individual.

### Ingresos brutos ilustrativos

La siguiente tabla solo multiplica el precio mensual publicado por una cantidad hipotética de cuentas activas. No descuenta impuestos, comisiones ni costos y no representa ventas actuales.

| Cuentas pagas hipotéticas | Ingreso bruto mensual a $20.000 | Ingreso bruto anualizado |
|---:|---:|---:|
| 10 | $200.000 | $2.400.000 |
| 25 | $500.000 | $6.000.000 |
| 50 | $1.000.000 | $12.000.000 |
| 100 | $2.000.000 | $24.000.000 |

### Punto de equilibrio y mínimo viable económico

El punto de equilibrio se calcula con:

**Cuentas necesarias = redondear hacia arriba [costos fijos mensuales / (precio mensual neto por cuenta − costo variable por cuenta)].**

Con el precio publicado, antes de comisiones e impuestos, cada cuenta aporta como máximo $20.000 al mes. Si se incluye un costo variable porcentual `r`, la contribución pasa a ser `$20.000 × (1 − r)`. Por ejemplo, a modo de sensibilidad y no como comisión real, un costo variable supuesto de 5% deja $19.000 de contribución por cuenta. Si los costos fijos fueran `$500.000`, se necesitarían `ceil(500.000 / 19.000) = 27` cuentas pagas; con costos fijos de `$1.000.000`, serían 53. Los dos niveles de costo fijo son escenarios de cálculo, no gastos observados.

| Escenario ilustrativo | Costos fijos mensuales supuestos | Variable supuesto | Contribución por cuenta | Cuentas para equilibrio |
|---|---:|---:|---:|---:|
| A | $500.000 | 0% | $20.000 | 25 |
| B | $500.000 | 5% | $19.000 | 27 |
| C | $1.000.000 | 5% | $19.000 | 53 |

**Mínimo viable económico propuesto:** antes de escalar, medir el costo real de operar el servicio y comprobar que un grupo piloto de comercios puede completar tareas clave y acepta pagar un precio. El MVP técnico ya existe en forma demostrable; el MVP comercial solo se considera validado cuando haya uso observado, cobros confirmados y costos medidos. Para cerrar un punto de equilibrio real, reemplazar los escenarios por facturas/cotizaciones de VPS, dominio, pagos, impuestos y horas de mantenimiento.

## Estrategia de marketing

### Posicionamiento

Para pequeños comercios que necesitan ordenar productos, clientes, stock y facturas, FactuFlash propone una aplicación web en español con consultas desde Android. Su mensaje debe enfocarse en la organización diaria y mostrar tareas reales de la versión actual. No prometer facturación móvil, integración fiscal productiva, automatización de pagos o beneficios de tiempo sin evidencia.

### Acciones para un lanzamiento controlado

1. Preparar una demo de tres minutos: acceso, crear/consultar productos y clientes, revisar factura y mostrar la consulta Android. Usar una cuenta ficticia de evaluación, nunca credenciales de producción.
2. Invitar a un grupo pequeño de comercios a un piloto voluntario. Registrar tareas, dificultades y comentarios con autorización.
3. Publicar videos cortos de tareas concretas y una página con alcance, precio, prueba, límites y canal de soporte claros.
4. Contactar contadores y comercios locales como posibles referidores; tratar cada contacto como exploratorio hasta que exista un acuerdo.
5. Revisar el mensaje y el precio a partir de uso real, conversiones y entrevistas, sin usar la encuesta de cinco casos para generalizar.

### Indicadores iniciales

| Indicador | Qué mide | Cómo obtenerlo |
|---|---|---|
| Comercios que aceptan el piloto | Interés inicial observado | Registro anónimo de invitaciones y respuestas |
| Finalización de tareas clave | Facilidad de uso | Porcentaje de participantes que completan cada tarea sin ayuda |
| Tiempo y errores por tarea | Fricción operativa | Observación de prueba, con consentimiento |
| Activación de prueba | Uso inicial | Altas que completan configuración y primer uso |
| Conversión a plan pago | Validación de ingresos | Suscripciones con pago confirmado, sin contar pruebas gratuitas |
| Cancelación y consultas | Retención y carga de soporte | Datos agregados por período, protegidos según la política de privacidad |

## Gestión del proyecto

FactuFlash se gestiona como un proyecto individual con ciclos de análisis, diseño, desarrollo, verificación, despliegue y documentación. El diagrama de Gantt existente es una reconstrucción estimada del período junio-diciembre de 2026 y no debe presentarse como bitácora exacta sin cotejar fechas con commits y registros.

| Etapa | Trabajo del proyecto | Evidencia |
|---|---|---|
| Inicio | Definir problema, público inicial, objetivos y alcance | Propuesta corregida, FODA y relevamiento |
| Planificación | Requisitos, casos de uso, arquitectura, datos, riesgos y cronograma | Matriz, diagramas, Gantt y casos de prueba |
| Ejecución | Construcción web/API y cliente Android | Repositorios separados y versiones compilables |
| Seguimiento y control | Revisión de cambios, CI, resultados, errores y seguridad | GitHub Actions, pruebas y checklist |
| Cierre | Validar demo, respaldos, manuales, presentación y lecciones | Evidencia de aceptación y paquete final |

El cierre académico prioriza pruebas y evidencia sobre agregar nuevas funciones. La demo, cuentas de evaluación, capturas y revisión del tutor deben tener responsables y fecha acordados.

## Contratos informáticos y propiedad intelectual

Un contrato informático acuerda derechos, obligaciones y límites sobre software, servicios digitales, datos o infraestructura. Para un servicio como FactuFlash serían pertinentes, según el modelo comercial y el asesoramiento profesional:

- **Condiciones de uso / suscripción SaaS:** acceso, precio, renovación, cancelación, disponibilidad, límites, soporte, tratamiento de datos y responsabilidades.
- **Licencia de uso:** qué puede hacer el cliente con el software; no implica necesariamente transferencia de titularidad del código.
- **Hosting y servicios de terceros:** disponibilidad, seguridad, copias y responsabilidades de proveedores de nube, pagos, correo y APIs.
- **Desarrollo o mantenimiento a medida:** alcance, entregables, hitos, aceptación, titularidad/licencia, confidencialidad y soporte.
- **Confidencialidad y tratamiento de datos:** acceso a información personal/comercial, finalidad, seguridad, retención y eliminación.

La Ley 11.723 incluye programas de computación fuente y objeto entre las obras protegidas. La DNDA ofrece un trámite de registro para software publicado. La marca “FactuFlash” se protege por un trámite distinto ante el INPI, que recomienda buscar antecedentes antes de solicitarla. En este proyecto no se afirma que el software o la marca estén registrados: ese estado debe comprobarse en los portales oficiales.

## Riesgos y decisiones pendientes

| Riesgo / incertidumbre | Consecuencia | Acción |
|---|---|---|
| Muestra de mercado pequeña y no probabilística | No permite estimar demanda ni precio aceptado | Mantener conclusiones exploratorias y ampliar entrevistas |
| Costos reales sin documentar | No puede afirmarse rentabilidad ni punto de equilibrio real | Incorporar facturas/cotizaciones y horas de trabajo |
| Emisión fiscal productiva no verificada | Riesgo de prometer una función no lista para clientes | Presentar integración como pendiente de validación si no hay evidencia |
| Android solo de consulta | Diferencia entre expectativas de una “app de facturación móvil” y alcance real | Mostrar claramente funciones móviles actuales |
| Dependencia de servicios externos | Interrupciones afectan facturación, cobros o consultas | Manejo de errores, respaldos y procedimientos de contingencia |
| Proyecto dependiente de una sola persona | Mantenimiento y soporte pueden demorarse | Documentar procedimientos y limitar el piloto inicial |

## Conclusión

FactuFlash tiene un producto demostrable y un modelo de suscripción propuesto, pero todavía no se validó como negocio con clientes pagos. La evidencia disponible justifica continuar un piloto acotado: los conteos de cinco encuestados indican problemas posibles, los competidores muestran alternativas activas y el producto implementa parte de la solución propuesta. Antes de afirmar viabilidad económica se deben medir costos reales, probar disposición a pagar y verificar el funcionamiento fiscal y de pagos.

## Fuentes

- Evidencia interna: [informe de relevamiento](Informe_de_Relevamiento_FactuFlash.md), [FODA](Analisis_FODA_FactuFlash.md) y [factibilidad](Factibilidad_FactuFlash.md).
- Precios públicos consultados el 11/12/2026: [FactuFlash](https://factuflash.com.ar/), [Alegra Argentina](https://www.alegra.com/argentina/facturacion-electronica/precios/) y [Contabilium](https://contabilium.com/ar/planes).
- Contexto MiPyME: [Ministerio de Economía](https://www.argentina.gob.ar/noticias/el-gobierno-nacional-amplia-la-inscripcion-de-las-empresas-en-el-registro-mipyme), dato informado el 06/04/2026.
- Propiedad intelectual: [Ley 11.723](https://www.argentina.gob.ar/normativa/nacional/42755/actualizacion), [registro de software de la DNDA](https://www.argentina.gob.ar/servicio/registrar-un-software-puesto-en-conocimiento-publico) y [registro de marca del INPI](https://www.argentina.gob.ar/inpi/marcas/registrar-una-marca).
