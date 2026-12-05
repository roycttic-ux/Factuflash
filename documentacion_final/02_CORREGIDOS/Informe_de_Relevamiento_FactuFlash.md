# Informe de relevamiento de usuarios — FactuFlash

**Estado:** exploratorio; se verificaron cinco respuestas históricas de encuesta. La entrevista sigue respaldada por un resumen secundario; el enlace del formulario existente fue verificado.  
**Revisión documental:** 5 de diciembre de 2026.  
**Alcance:** aplicación web de gestión y facturación, con cliente Android de consulta.

## Para qué se hizo

El relevamiento busca entender cómo se registran las ventas y la facturación en un comercio pequeño, qué problemas aparecen en ese trabajo y qué funciones conviene evaluar en FactuFlash. La información disponible no alcanza para describir a todos los comercios ni para medir el tamaño de un mercado.

## Material localizado y calidad de la evidencia

| Material | Qué se encontró | Calidad / limitación |
|---|---|---|
| Resumen de entrevista en un trabajo anterior | Describe a una persona vinculada a un comercio minorista de productos musicales en Buenos Aires. El resumen dice que usaba la plataforma de facturación de AFIP y hojas de cálculo; estima más de una hora diaria entre facturar y ordenar comprobantes; menciona interés en relacionar facturación e inventario y sugiere avisos de vencimientos. | Evidencia secundaria: el resumen existe, pero no están disponibles aquí el formulario, las preguntas, una transcripción, una grabación ni la fecha. Los detalles deben confirmarse con el original o con la persona entrevistada. No se presentan como citas literales. |
| Encuesta histórica | Se verificó en Drive una hoja de respuestas con cinco registros fechados el 2 de octubre de 2025. El enlace al formulario de respuesta fue proporcionado por el autor y se comprobó que abre. | Evidencia primaria de respuestas; muestra pequeña y no probabilística. Solo se publican conteos agrupados, sin datos identificatorios. |
| Código del sistema | La web y la API gestionan productos, clientes y facturas; Android permite consultas. | Evidencia del alcance implementado, no prueba de que esas funciones satisfagan a usuarios. |

El resumen de entrevista aparece en el archivo [Relevamiento de usuario, empatía y persona](Relevamiento_Usuario_Empatia_y_Persona.md). Ese archivo desarrolla un perfil anónimo y deja en claro qué datos no se conocen. Este informe no agrega respuestas nuevas.

## Resultados de la encuesta existente

**Formulario para responder:** [Sistema de facturación](https://docs.google.com/forms/d/e/1FAIpQLSdLFFFeS7158fB4Yd5yhC4NBW7Qw58s1UpWwQG4Ddezn6JGag/viewform?usp=header). Se verificó que la página abre. El formulario solicita nombre y edad; por eso no es anónimo y no debe publicarse una exportación identificable.

La hoja de respuestas contiene cinco registros fechados el 2 de octubre de 2025. Es una muestra pequeña y no probabilística; describe únicamente a quienes respondieron y no permite generalizar al conjunto de comercios. El informe publica solo conteos agrupados.

| Tema | Resultado |
|---|---|
| Uso de un sistema de facturación | 1 de 5 indicó que sí; 4 de 5, que no. |
| Control de stock | 2 de 5 indicaron que sí; 3 de 5, que no. |
| Actualización automática del precio según el dólar | 2 de 5 respondieron que sí; 3 de 5, que no. |
| Disposición a pagar | Las respuestas tienen formatos distintos o ambiguos; no se calcula promedio ni rango. |
| Tipo de actividad | Las respuestas abiertas son heterogéneas; no permiten una clasificación representativa. |

Hay una inconsistencia en el instrumento: una persona indicó que usa un sistema, pero las cinco respuestas a cómo lo adquirieron dicen «No tengo». No se resuelve suponiendo cuál respuesta es correcta.

El relevamiento anterior describe a una persona vinculada a un comercio minorista de productos musicales que combinaba facturación y hojas de cálculo. Ese material sigue siendo un resumen secundario y no se mezcla con los conteos de la encuesta.

Como hipótesis de diseño, tiene sentido mostrar primero el recorrido web de productos, clientes y facturas, y presentar Android como una herramienta de consulta. La encuesta no valida por sí sola que esas funciones satisfagan a usuarios. La implementación actual tampoco permite afirmar que Android emita facturas o que existan los recordatorios sugeridos.

## Mapa de empatía y persona

El mapa de empatía y la persona anónima se mantienen en [Relevamiento_Usuario_Empatia_y_Persona.md](Relevamiento_Usuario_Empatia_y_Persona.md). Son perfiles de trabajo construidos a partir de un único resumen de entrevista; no son una muestra de mercado. No se asignan nombre, edad, ingresos, tamaño del comercio ni citas que no estén respaldados por la fuente.

## Qué falta para completar el relevamiento

1. **Recuperar la fuente primaria de la entrevista:** localizar el trabajo original, la fecha y, si existen, preguntas, notas o respuestas; confirmar con esa fuente los detalles del resumen.
2. **Documentar el uso del formulario:** el enlace de respuesta ya está localizado; falta confirmar cómo se difundió, en qué período y a qué participantes.
3. **Aclarar método y consentimiento:** confirmar cómo se difundió la encuesta, el criterio de selección y si hubo autorización para el uso académico. La hoja fuente incluye datos identificatorios; mantenerla privada y no publicar la exportación original.
4. **Conservar resultados fieles:** reportar los cinco casos como conteos descriptivos; no promediar montos escritos en formatos diferentes ni resolver respuestas contradictorias por inferencia.
5. **Vincular hallazgos y alcance:** para cada necesidad, indicar si está implementada en web, Android, propuesta o pendiente de validar.
6. **Cerrar la revisión:** revisar el documento con el tutor y registrar las correcciones solicitadas.

Hasta completar estos puntos, el relevamiento debe presentarse como exploratorio, sin afirmaciones generalizables.

## Instrumento para una nueva entrevista

Estas son preguntas sugeridas para una entrevista breve. Son una guía sin respuestas; no deben presentarse como una entrevista realizada.

1. ¿Cómo registrás hoy una venta y cómo emitís su comprobante?
2. ¿Qué herramientas usás para clientes, productos y stock?
3. ¿Qué parte de ese trabajo te lleva más tiempo o te genera más errores?
4. ¿Qué información necesitás consultar cuando no estás frente a la computadora?
5. ¿Cómo relacionás actualmente una factura con el producto vendido?
6. ¿Qué avisos o recordatorios te resultarían útiles? ¿Por qué?
7. Si pudieras simplificar una sola tarea, ¿cuál elegirías?

Registrar fecha, modalidad y código anónimo de participante. Pedir autorización para tomar notas y usar un resumen sin datos personales. Evitar recopilar nombre, correo, ingresos o datos fiscales que no sean necesarios para el estudio.

## Encuesta aplicada y opciones para una nueva ronda

La encuesta existente ya tiene respuestas comprobables. No hace falta crear otra para afirmar que hubo un relevamiento; primero conviene recuperar el formulario original y confirmar el método y el consentimiento. La hoja fuente contiene datos identificatorios y se mantiene privada. El enlace público de respuesta está arriba; no compartir exportaciones con datos personales.

El formulario preguntó sobre disposición a pagar por un sistema de facturación y stock, uso actual de sistemas, actividad comercial, control de stock, actualización de precios vinculada al dólar y forma de adquisición del sistema. Las preguntas abiertas sobre precios y actividad produjeron respuestas difíciles de comparar. Además, hay una contradicción entre el uso declarado de un sistema y la forma de adquisición.

Para una futura ronda, solo si el tutor la solicita, se puede usar el [generador anónimo opcional](Crear_Formulario_Relevamiento.gs). No ejecutarlo para duplicar la encuesta ya respondida. Una nueva versión debería evitar datos identificatorios, aclarar consentimiento, definir moneda y período en preguntas de precio y separar el uso actual de la forma de adquisición. Sus respuestas deben identificarse aparte de estos cinco registros históricos.
