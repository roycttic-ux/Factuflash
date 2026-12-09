/**
 * Genera una encuesta anónima de relevamiento para FactuFlash.
 * Ejecutar una sola vez: cada ejecución crea un formulario nuevo.
 */
function crearEncuestaFactuFlash() {
  const formulario = FormApp.create(
    'Relevamiento de necesidades comerciales — FactuFlash',
    true
  );

  formulario
    .setDescription(
      'Encuesta breve para un trabajo académico de Analista de Sistemas. ' +
      'La participación es voluntaria y las respuestas se analizarán de forma anónima. ' +
      'No escribas nombres, correos, CUIT, datos fiscales ni información confidencial. ' +
      'Duración aproximada: 3 minutos. Las funciones mencionadas son opciones para evaluar, ' +
      'no una promesa de que ya estén implementadas.'
    )
    .setCollectEmail(false);

  formulario.addMultipleChoiceItem()
    .setTitle('¿Qué tipo de actividad comercial realizás?')
    .setChoiceValues([
      'Comercio minorista',
      'Servicios',
      'Emprendimiento o venta desde el hogar',
      'Otra actividad',
      'Prefiero no responder'
    ])
    .setRequired(true);

  formulario.addCheckboxItem()
    .setTitle('¿Cómo registrás actualmente ventas y comprobantes?')
    .setChoiceValues([
      'A mano o en papel',
      'Planillas (por ejemplo, Excel o Google Sheets)',
      'Sistema de facturación',
      'Sistema de punto de venta',
      'Combinación de varias herramientas',
      'No me encargo de esa tarea'
    ])
    .setRequired(true);

  formulario.addMultipleChoiceItem()
    .setTitle('En un día habitual, ¿cuánto tiempo dedicás a registrar ventas, facturar y ordenar comprobantes?')
    .setChoiceValues([
      'Menos de 15 minutos',
      'Entre 15 y 30 minutos',
      'Entre 31 y 60 minutos',
      'Más de una hora',
      'Varía mucho o no lo hago todos los días'
    ])
    .setRequired(true);

  formulario.addCheckboxItem()
    .setTitle('¿Cómo llevás el control de productos o stock?')
    .setChoiceValues([
      'En papel',
      'En una planilla',
      'Con un sistema',
      'No llevo stock',
      'No corresponde a mi actividad'
    ])
    .setRequired(true);

  formulario.addParagraphTextItem()
    .setTitle('¿Qué parte de registrar ventas, facturar o controlar productos te resulta más difícil?')
    .setRequired(false);

  formulario.addScaleItem()
    .setTitle('¿Qué tan útil te sería consultar desde el teléfono productos, clientes o facturas?')
    .setBounds(1, 5)
    .setLabels('Nada útil', 'Muy útil')
    .setRequired(true);

  formulario.addCheckboxItem()
    .setTitle('¿Qué funciones te resultarían útiles en un sistema de gestión?')
    .setChoiceValues([
      'Registrar productos y controlar stock',
      'Guardar datos de clientes',
      'Emitir y consultar facturas',
      'Descargar o compartir comprobantes en PDF',
      'Consultar información desde el teléfono',
      'Recibir recordatorios de vencimientos',
      'Otra (describí cuál en la pregunta siguiente)'
    ])
    .setRequired(true);

  formulario.addParagraphTextItem()
    .setTitle('Si elegiste “Otra”, o si querés aclarar tu respuesta anterior, ¿qué agregarías?')
    .setRequired(false);

  formulario.addMultipleChoiceItem()
    .setTitle('¿Te serviría recibir recordatorios de vencimientos relacionados con tu actividad?')
    .setChoiceValues([
      'Sí',
      'No',
      'No estoy seguro/a',
      'No corresponde a mi actividad'
    ])
    .setRequired(true);

  formulario.addParagraphTextItem()
    .setTitle('Si pudieras simplificar una sola tarea de tu trabajo, ¿cuál elegirías?')
    .setRequired(false);

  formulario.addMultipleChoiceItem()
    .setTitle('¿Aceptás participar voluntariamente y que tu respuesta se analice de forma anónima para este trabajo académico?')
    .setHelpText('Si elegís “No”, esa respuesta no debe incluirse en los resultados del relevamiento.')
    .setChoiceValues(['Sí', 'No'])
    .setRequired(true);

  Logger.log('Enlace para responder: ' + formulario.getPublishedUrl());
  Logger.log('Enlace para editar: ' + formulario.getEditUrl());
}
