# Informe de relevamiento de usuarios — FactuFlash

**Estado:** preliminar; distingue un resumen existente de la evidencia primaria que falta.  
**Revisión documental:** 4 de diciembre de 2026.  
**Alcance:** aplicación web de gestión y facturación, con cliente Android de consulta.

## Para qué se hizo

El relevamiento busca entender cómo se registran las ventas y la facturación en un comercio pequeño, qué problemas aparecen en ese trabajo y qué funciones conviene evaluar en FactuFlash. La información disponible no alcanza para describir a todos los comercios ni para medir el tamaño de un mercado.

## Material localizado y calidad de la evidencia

| Material | Qué se encontró | Calidad / limitación |
|---|---|---|
| Resumen de entrevista en un trabajo anterior | Describe a una persona vinculada a un comercio minorista de productos musicales en Buenos Aires. El resumen dice que usaba la plataforma de facturación de AFIP y hojas de cálculo; estima más de una hora diaria entre facturar y ordenar comprobantes; menciona interés en relacionar facturación e inventario y sugiere avisos de vencimientos. | Evidencia secundaria: el resumen existe, pero no están disponibles aquí el formulario, las preguntas, una transcripción, una grabación ni la fecha. Los detalles deben confirmarse con el original o con la persona entrevistada. No se presentan como citas literales. |
| Encuesta | Un borrador de trabajo menciona cinco respuestas. No se localizaron el formulario, las respuestas individuales ni una tabla de resultados en el repositorio actual. | No verificable. No se incorporan esas cinco respuestas a porcentajes, gráficos ni conclusiones. |
| Código del sistema | La web y la API gestionan productos, clientes y facturas; Android permite consultas. | Evidencia del alcance implementado, no prueba de que esas funciones satisfagan a usuarios. |

El resumen de entrevista aparece en el archivo [Relevamiento de usuario, empatía y persona](Relevamiento_Usuario_Empatia_y_Persona.md). Ese archivo desarrolla un perfil anónimo y deja en claro qué datos no se conocen. Este informe no agrega respuestas nuevas.

## Síntesis exploratoria

Según el resumen secundario disponible, la persona entrevistada combinaba facturación con hojas de cálculo para organizar ventas y dedicaba un tiempo considerable a ordenar esa información. El vínculo entre productos, ventas e inventario aparece como una oportunidad que habría que comprobar. Los avisos de vencimientos fueron una sugerencia, no una función validada ni implementada.

Como hipótesis de diseño, tiene sentido mostrar primero el recorrido web de productos, clientes y facturas, y presentar Android como una herramienta de consulta. La implementación actual no permite afirmar que la app móvil emita facturas o que los recordatorios sugeridos estén disponibles.

## Mapa de empatía y persona

El mapa de empatía y la persona anónima se mantienen en [Relevamiento_Usuario_Empatia_y_Persona.md](Relevamiento_Usuario_Empatia_y_Persona.md). Son perfiles de trabajo construidos a partir de un único resumen de entrevista; no son una muestra de mercado. No se asignan nombre, edad, ingresos, tamaño del comercio ni citas que no estén respaldados por la fuente.

## Qué falta para completar el relevamiento

1. **Recuperar la fuente primaria:** el trabajo original que contiene el resumen, su fecha y, si existen, las preguntas, notas o respuestas. Verificar que la entrevista ocurrió y corregir el resumen con esa fuente.
2. **Resolver la encuesta:** encontrar el formulario y los registros que originaron la mención de cinco respuestas. Confirmar el número real, el período y la pregunta asociada a cada resultado. Si no existen, quitar esa mención o realizar una encuesta nueva y reportar solo las respuestas efectivamente recibidas.
3. **Documentar el método:** indicar período, modalidad, criterios de selección, perfil general de participantes, cantidad efectiva y forma de resguardar el anonimato. No incluir nombres, correos ni información del negocio que permita identificar a una persona.
4. **Presentar resultados verificables:** separar entrevista y encuesta; incluir conteos o citas solo cuando la fuente primaria los respalde; distinguir respuestas de interpretación.
5. **Vincular hallazgos y alcance:** para cada necesidad, indicar si está implementada en web, en Android, propuesta o pendiente de validar. No convertir sugerencias en funciones existentes.
6. **Cerrar la revisión:** revisar el documento y la persona con el tutor y registrar los cambios solicitados.

Hasta completar estos puntos, el relevamiento debe entregarse como exploratorio y preliminar, sin porcentajes ni afirmaciones generalizables.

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

## Encuesta breve sugerida

Esta propuesta es un instrumento pendiente. No contiene resultados ni un tamaño de muestra definido. Para crear el Google Form en tu cuenta, está el [generador de Apps Script](Crear_Formulario_Relevamiento.gs). Abrí `script.new`, pegá el contenido del archivo, ejecutá una sola vez `crearEncuestaFactuFlash` y aceptá los permisos de Google. El registro de ejecución muestra el enlace para responder y el enlace privado para editar. Cada ejecución crea un formulario nuevo, así que no vuelvas a correrla si ya tenés el enlace. El script desactiva la recolección de correos. Antes de compartirlo, revisá las opciones de acceso que permita tu cuenta de Google.

Cuando recibas respuestas reales, exportá un resumen o una planilla sin nombres ni datos identificatorios y pasámela para ordenarla. El número informado debe ser el número efectivo de respuestas válidas; la encuesta no tiene una cantidad mínima institucional confirmada.

- ¿Qué tipo de actividad comercial realizás? (respuesta abierta, sin nombre del negocio)
- ¿Cómo registrás ventas y comprobantes hoy? (respuesta abierta)
- ¿Qué herramientas usás para productos y stock? (selección múltiple y “otra”)
- ¿Cuánto tiempo aproximado dedicás por día a facturación y orden de comprobantes? (intervalos, incluida la opción “no aplica”)
- ¿Qué tan importante es para vos consultar productos, clientes y facturas desde el teléfono? (escala de 1 a 5)
- ¿Qué tarea te gustaría resolver primero? (respuesta abierta)
- ¿Te serviría recibir avisos de vencimientos? (sí / no / no sabe; comentario opcional)
- ¿Autorizás que las respuestas se usen de forma anónima en un trabajo académico? (sí / no)

Para que los resultados sean interpretables, definir antes la fecha de cierre, evitar respuestas duplicadas y guardar una copia del formulario y una exportación sin identificadores personales. Publicar solo el número real de respuestas y los conteos comprobables. No afirmar representatividad estadística a partir de una muestra pequeña o de conveniencia.
