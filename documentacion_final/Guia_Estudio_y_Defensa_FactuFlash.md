# Guía de estudio y defensa oral — FactuFlash

**Alumno:** Ulises Roig · **Integrante único**  
**Correo institucional:** ulises.roig@davinci.edu.ar  
**Carrera:** Analista de Sistemas · Escuela Da Vinci  
**Proyecto:** sistema de facturación web con aplicación Android complementaria  
**Actualización:** 4 de diciembre de 2026

> Esta guía explica el sistema tal como se describió en la documentación y la revisión previa del proyecto. Distingue funciones implementadas, alcance conceptual y pendientes que deben comprobarse antes de exponer.

## 1. Explicación breve del proyecto

FactuFlash busca ayudar a pequeños comercios a organizar clientes, productos, stock, facturas, caja y reportes desde una aplicación web. La API centraliza las operaciones y la autenticación. La app Android sirve para consultar información del negocio desde el teléfono.

Una explicación de 30 segundos:

> “FactuFlash es un sistema de gestión y facturación para pequeños comercios. La web concentra las operaciones de administración y emisión de comprobantes. Está construida con Vue y TypeScript y consume una API REST desarrollada en Laravel. La app Android, hecha en Java, consulta información a través de esa misma API. El proyecto también integra servicios externos, pero la validación productiva de comprobantes con ARCA todavía debe completarse; por eso la documentación no afirma que ya esté validada en producción.”

## 2. Arquitectura y tecnologías

| Parte | Tecnología / responsabilidad |
|---|---|
| Interfaz web | Vue 3 + TypeScript; pantallas para clientes, productos, facturación y administración. |
| API | Laravel 12; valida solicitudes, aplica reglas de negocio y entrega respuestas REST. |
| Autenticación API | Laravel Sanctum. |
| Persistencia | MySQL, configurado en el backend. |
| App Android | Java; Retrofit y Gson para comunicarse con la API y convertir JSON. |
| ARCA / WSFE | Integración prevista/configurada; los ensayos automáticos usan respuestas simuladas. Falta comprobar una emisión real en entorno productivo. |
| Mercado Pago | Hay módulos para suscripciones y POS; no presentar como integración productiva comprobada sin una prueba real. |
| Índice de inflación | La vista de productos consulta ArgentinaDatos. El sistema propone el ajuste y la persona revisa y confirma el nuevo precio. No es una conversión automática de moneda. |

### Recorrido de una solicitud web

1. La persona inicia sesión en la web.
2. Vue envía una solicitud HTTP a la API Laravel.
3. Sanctum y los controles de autorización verifican acceso.
4. El backend valida los datos y ejecuta la lógica correspondiente.
5. Laravel lee o escribe la información en MySQL.
6. La API responde en JSON y Vue actualiza la pantalla.

### Recorrido desde Android

1. La app Java solicita datos de la cuenta autenticada.
2. Retrofit envía la petición a los endpoints de la API.
3. Gson convierte la respuesta JSON en objetos que Android puede mostrar.
4. El usuario consulta tablero, productos, clientes y facturas.

**Límite que hay que explicar:** la app Android revisada es de consulta. No se debe afirmar que emite, edita o anula facturas desde el teléfono.

## 3. Diagramas: qué muestran y cómo explicarlos

Los cinco diagramas editables están enlazados desde [el índice de diagramas](Indice_Lucid_y_estado.md). Arquitectura y componentes enlazan a sus versiones corregidas. Dos modelos se titulan “conceptual” porque no son una exportación exacta de las migraciones.

### Diagrama de casos de uso

Muestra los actores externos y los servicios con los que interactúa el sistema. Debe leerse junto con el alcance verificado: la web concentra operaciones; Android consulta panel, productos, clientes y facturas. La autorización de ARCA no debe confundirse con generar un PDF.

**Para defenderlo:** “El diagrama resume qué solicita cada actor. La app móvil consulta; las operaciones de gestión se realizan desde la web. Las integraciones externas aparecen como servicios y su validación productiva está pendiente.”

### Modelo entidad–relación (ER)

Explica el núcleo del esquema y sus relaciones: un titular puede tener productos, destinatarios y facturas; el destinatario de una factura es opcional (`recipient_id` admite `NULL`); cada factura tiene renglones en `invoice_items` y cada renglón referencia un producto. Los cajeros son usuarios con `role=cashier` vinculados al titular por `owner_id`; no existe una tabla `cashiers`.

**Para defenderlo:** “El detalle de factura separa el encabezado del comprobante de sus productos. Así se representa una factura con varios ítems y se conserva el precio/cantidad usados en cada renglón.”

**Alcance:** el archivo `.drawio` muestra un modelo lógico parcial del núcleo. Sus tablas y relaciones principales se cotejaron con las migraciones. Omite tablas como `user_settings`, `invoice_payments`, `subscription_payments`, `pos_devices` e `invoice_submissions`, además de tablas del framework, por lo que no es un esquema físico completo. El diagrama de Lucid sigue siendo conceptual y debe sincronizarse con esta versión antes de presentarlo como el modelo vigente.

### Diagrama de clases

Resume las clases de dominio y componentes principales que aparecen en el sistema. El modelo conceptual permite explicar responsabilidades y asociaciones, pero no sustituye la lista exacta de atributos, tipos y relaciones del código Laravel.

**Para defenderlo:** “El diagrama sirve para explicar cómo se organiza el dominio. Es conceptual; las tablas y asociaciones definitivas se cotejan con los modelos y migraciones.”

### Diagrama de arquitectura

Presenta los bloques grandes y sus comunicaciones: frontend web y app móvil → API REST → MySQL y servicios externos.

**Para defenderlo:** “Web y Android son clientes separados que comparten la API. Esto centraliza autenticación y reglas de negocio. La base de datos no debería exponerse directamente a las aplicaciones cliente.”

### Diagrama de componentes

Muestra las vistas web y Android conectadas a rutas y controladores de la API, con servicios, persistencia e integraciones externas.

**Para defenderlo:** “El diagrama separa responsabilidades dentro de la solución. No son microservicios: el backend es una API Laravel que reúne estos componentes.”

## 4. Facturas, PDF y conexión con ARCA

- El sistema administra datos de clientes y productos, crea/lista/consulta facturas y genera una salida PDF.
- También ofrece exportaciones de datos en Excel y ZIP.
- ARCA/WSFE es una integración fiscal distinta de generar un PDF. Un PDF propio no demuestra por sí solo que el comprobante haya sido autorizado por ARCA.
- La validación automatizada registrada utiliza mocks/simulaciones. Hasta completar una prueba real con credenciales y certificados de prueba autorizados, la respuesta correcta es: **“la validación productiva queda pendiente”**.
- No incluyas certificados privados, tokens ni contraseñas en la presentación, el repositorio o capturas.

## 5. ¿Dónde se guardan las fotos y los archivos?

En la **web**, el controlador de productos recibe imágenes JPG, PNG, WebP o GIF de hasta 2 MB y las guarda en el disco público de Laravel, dentro de `api/storage/app/public/products/`. El logo de empresa se guarda en `api/storage/app/public/logos/`. La base de datos conserva las rutas, no el contenido binario de las fotos. En Docker, el volumen `api_storage` monta el directorio `storage` de la API y también queda disponible en Nginx para servir archivos.

En **Android**, no hay una función para elegir desde galería, sacar con cámara o subir fotos de productos. El logo de la app es un recurso incluido en el APK (`app/src/main/res/drawable/logo.png`). La app no guarda fotos del negocio en el teléfono.

Las copias de MySQL no incluyen por sí mismas las imágenes que están en `api_storage`; para una recuperación completa también debe respaldarse ese volumen. No se afirma que una restauración haya sido probada.

## 6. Seguridad y datos

- La autenticación de la API usa tokens de Sanctum; las contraseñas no deberían guardarse en texto claro.
- Los endpoints deben validar entrada y permisos antes de modificar clientes, productos o facturas.
- Para exponer, utiliza cuentas de prueba y datos ficticios. No muestres contraseñas reales, tokens, datos fiscales reales ni certificados.
- Una variable en `.env.example` es documentación de configuración; los secretos verdaderos deben vivir en el `.env` local o en el entorno seguro del despliegue y nunca subirse a Git.

## 7. Pruebas: qué se espera y qué no afirmar

La matriz de pruebas describe escenarios manuales; no equivale a evidencia de que todos se hayan ejecutado. En la revisión del 4 de diciembre de 2026, `npm run build` terminó correctamente y `php artisan test` aprobó localmente 109 pruebas con 432 aserciones en PHP 8.2 y SQLite en memoria. GitHub Actions también registra su propia suite web/API aprobada (run 3: 108 pruebas, 430 aserciones) y Android aprobó `assembleDebug`, `testDebugUnitTest` y `lintDebug` en el run 24. Son resultados automatizados; no equivalen a aceptación integral.

El último intento de despliegue falló al iniciar SCP porque no estaban configuradas las credenciales SSH. No se ejecutaron la instalación ni la compilación en el servidor; la cuenta propietaria debe revisar los secretos de despliegue antes de volver a intentarlo.

La portada de la demo respondió HTTP 200, pero no se probaron el inicio de sesión ni las operaciones internas. La matriz de aceptación sigue pendiente. Para la defensa, registra fecha, entorno, precondiciones, pasos, resultado esperado, resultado observado y evidencia.

Escenarios prioritarios para practicar:

1. Inicio de sesión válido e inválido.
2. Alta, consulta y actualización de cliente.
3. Alta de producto y control de stock.
4. Creación de factura con uno y varios renglones; cálculo de total.
5. Consulta del detalle y generación del PDF.
6. Exportación Excel/ZIP.
7. Consulta desde Android de tablero, productos, clientes y facturas.
8. Rechazo de operaciones no autorizadas.
9. Manejo de error o indisponibilidad de ARCA/Mercado Pago.
10. Ajuste de precio por inflación revisado y confirmado por la persona usuaria.

No presentes un escenario como “aprobado” hasta correrlo y anotar su resultado.

## 8. Investigación y cronograma

- La encuesta disponible tiene cinco respuestas. Sirve como exploración inicial, no para generalizar a todos los comercios.
- La comparación de Contabilium y Alegra resume información publicada por los proveedores; no es una prueba independiente de ambos productos.
- El cronograma de seis meses (aproximadamente junio–diciembre de 2026) fue reconstruido como estimación. No debe describirse como fecha exacta de cada commit si no se corrobora con el historial de Git.

## 9. Preguntas frecuentes de la mesa

**¿Por qué separar frontend y backend?**  
La interfaz presenta datos y recoge acciones; la API valida permisos y reglas y centraliza el acceso a la base. Android puede reutilizar esa API.

**¿Por qué hacer una app móvil si ya existe la web?**  
Para ofrecer consulta rápida desde el teléfono. El alcance móvil revisado es complementario y de lectura; no reemplaza las operaciones web.

**¿El PDF es una factura electrónica autorizada?**  
No necesariamente. El PDF es un archivo generado por el sistema. La autorización fiscal depende de la integración con ARCA; en este estado su validación productiva sigue pendiente.

**¿Qué pasa si ARCA no responde?**  
La operación debe informar el error y evitar mostrar como autorizada una factura que no recibió confirmación. El comportamiento exacto se debe demostrar en el código y las pruebas.

**¿La app móvil actualiza precios automáticamente con la inflación?**  
No. La vista consulta el índice y la persona usuaria revisa y confirma el porcentaje aplicado.

**¿Los diagramas describen exactamente cada clase y tabla del código?**  
Los diagramas ER y de clases son conceptuales. Se usan para explicar el dominio; el cotejo final con migraciones y modelos evita confundirlos con el esquema físico exacto.

**¿Dónde están las fotos?**  
En la web, el controlador de productos guarda archivos en el disco público de Laravel: `storage/app/public/products/`; el logotipo se guarda en `storage/app/public/logos/`. La API conserva la ruta en la base y expone los archivos mediante `/api/storage/...`. En Docker, ambos quedan dentro del volumen persistente `api_storage`, compartido con Nginx en modo de lectura. La app Android actual no sube ni guarda fotos de productos; su logo está empaquetado como recurso de la aplicación.

## 10. Demostración oral sugerida

1. Explicar el problema que resuelve y quién lo usaría.
2. Mostrar el flujo web: acceso → cliente/producto → factura → PDF.
3. Mostrar un reporte/exportación y el manejo de stock.
4. Abrir la app Android y demostrar solo las consultas implementadas.
5. Explicar arquitectura y ER con los diagramas de Lucid.
6. Distinguir claramente funciones probadas, integraciones mock y pendientes productivos.
7. Cerrar con limitaciones actuales, pruebas pendientes y próximos pasos.

## Estado para cerrar la entrega

**Confirmado**

- El sistema web/API y la aplicación Android tienen repositorios separados: https://github.com/roycttic-ux/Factuflash y https://github.com/roycttic-ux/FactuFlashMovil.
- El APK de evaluación y los informes están en la [ejecución 24 de Android CI](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406). Es una compilación de depuración; el artefacto vence el 3 de enero de 2027.
- CI compiló Android y completó una prueba automatizada de interfaz en emulador con API local y datos ficticios. Esto no prueba la demo pública ni un teléfono físico.
- La app Android permite consultar panel, productos, clientes y facturas. No emite ni modifica facturas y no guarda fotos.

**Pendiente**

- Corregir el despliegue de la demo pública y probar el acceso y las operaciones con una cuenta autorizada. El último intento de despliegue falló en SCP; no se han probado operaciones públicas.
- Instalar el APK en un teléfono físico y guardar evidencia de la prueba.
- Ejecutar los casos manuales de aceptación web y móvil, registrar entorno, fecha y resultados, y agregar evidencia.
- Preparar cuentas temporales para la mesa en el entorno que se vaya a usar. Las cuentas locales de prueba no sirven para ingresar a la demo pública.
- Contrastar el modelo ER y el diagrama de clases con migraciones y modelos antes de presentarlos como exactos.
- Confirmar con el tutor los prototipos, la propuesta y el material final; cotejar fechas del cronograma con registros reales.
- Agregar los registros del primer parcial, segundo parcial y simulacro si existen. No reconstruirlos de memoria.
- Grabar los videos demo y comercial. El [guion de ambos](Guion_Videos_Demo_y_Comercial.md) es material de preparación, no evidencia de grabación.
- Validar la integración fiscal en homologación y producción solo con autorización, certificados y credenciales válidos. La validación productiva sigue pendiente.
- Revisar la versión final del PDF y la paginación de los DOCX antes de enviarlos al tutor.

