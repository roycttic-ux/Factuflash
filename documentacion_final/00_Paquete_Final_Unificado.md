# FactuFlash — guía del paquete de entrega

**Proyecto:** sistema web de gestión y facturación, con una aplicación Android de consulta.  
**Autor:** Ulises Roig, trabajo individual.  
**Repositorio web y API:** [roycttic-ux/Factuflash](https://github.com/roycttic-ux/Factuflash).  
**Repositorio Android:** [roycttic-ux/FactuFlashMovil](https://github.com/roycttic-ux/FactuFlashMovil). Los proyectos tienen historiales Git separados.

## Por dónde empezar

1. Consultá la [matriz de entregables](02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md). Distingue los documentos disponibles de las pruebas y aprobaciones que todavía faltan.
2. Estudiá la [guía de exposición](02_Guia_de_Exposicion.md) para repasar el funcionamiento, la arquitectura, las relaciones de datos, las fotos y el alcance móvil.
3. Revisá el [índice de diagramas Lucid](03_DIAGRAMAS/README_Lucid.md) para abrir los modelos editables actuales.
4. Usá el [plan de cierre](02_CORREGIDOS/Plan_de_Cierre_Ordenado.md) para organizar las pruebas y evidencias pendientes.
5. Para probar cuentas, seguí la [guía de cuentas locales](05_Cuentas_Prueba_Locales.md). No son accesos para el sitio público.

## Material de esta carpeta

- `02_CORREGIDOS/`: matriz, requisitos, casos de uso, manuales, análisis FODA, SCAMPER, factibilidad y [el informe de relevamiento](02_CORREGIDOS/Informe_de_Relevamiento_FactuFlash.md).
- `03_DIAGRAMAS/`: referencias a Lucid, archivos draw.io, prototipos, interfaces y cronograma.
- `04_PDF_FINAL_BORRADOR/`: fuentes LaTeX y borradores.
- [Guía de exposición](02_Guia_de_Exposicion.md).
- [Estado técnico Android](Android_Estado_Verificado.md).
- [Guion de videos demo y comercial](Guion_Videos_Demo_y_Comercial.md); es un guion, no una grabación.
- [Guía de despliegue](../GUIA_DESPLIEGUE.md).
- [Cuentas de prueba locales](05_Cuentas_Prueba_Locales.md).
- [Generador opcional de Google Form para una ronda futura](02_CORREGIDOS/Crear_Formulario_Relevamiento.gs); la encuesta histórica ya tiene cinco respuestas verificadas en el informe.

Las consignas y documentos originales recibidos de la institución se conservan en la carpeta local del proyecto, pero no forman parte de este repositorio público. No se publican aquí por tratarse de material institucional.

## Funcionamiento comprobado en el código

La web usa Vue 3, TypeScript y Vite; la API usa Laravel 12, PHP 8.2 y Sanctum; la configuración Docker declara MySQL 8, PHP-FPM y Nginx. Android es un cliente Java separado que consulta la API. En esta versión, Android no crea ni modifica facturas.

La web guarda imágenes de productos en `api/storage/app/public/products/` y logos comerciales en `api/storage/app/public/logos/`. MySQL conserva las rutas; los archivos permanecen en el almacenamiento de Laravel. En Docker, el volumen `api_storage` conserva esos archivos. Android no permite cargar fotos; el logo de la app está incluido dentro del APK.

## Evidencia de compilación y pruebas automatizadas

La [ejecución 9 de GitHub Actions](https://github.com/roycttic-ux/Factuflash/actions/runs/47390652872) aprobó 109 pruebas de API (432 aserciones), compiló la interfaz web y comprobó en CI el seeder local de cuatro perfiles ficticios. Esto no crea cuentas en la base XAMPP del usuario ni en la demo pública.

La [ejecución 24 de Android](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) compiló la aplicación y ejecutó pruebas automatizadas, incluida una prueba de interfaz en emulador con una API local y datos ficticios. El APK es de depuración; falta instalarlo y probarlo en un teléfono físico y con un servidor real.

## Estado de entrega

El [PDF del proyecto](FactuFlash_Proyecto_Final.pdf) es todavía un borrador y no contiene las imágenes Lucid actuales. Hace falta regenerarlo e inspeccionar cada página antes de entregarlo. La fuente `main.tex` compila, pero no genera ni reemplaza el PDF publicado.

El acceso público respondía HTTP 200 en la revisión del 4 de diciembre de 2026 y todavía mostraba «EMAIL» en inglés, aunque el código fuente está en español. El último despliegue falló antes de copiar archivos por falta de autenticación SSH. El flujo ya admite contraseña o clave privada, pero faltan los secretos del servidor y una nueva ejecución exitosa.

También quedan pruebas de aceptación web y móvil con evidencia, validación en dispositivo físico y del sitio desplegado, revisión del tutor y grabación de los videos. La [matriz](02_CORREGIDOS/Matriz_Trazabilidad_Entregables.md) y el [plan de cierre](02_CORREGIDOS/Plan_de_Cierre_Ordenado.md) mantienen el detalle.

No se presenta como aprobada una función que no se haya probado, ni como terminada una entrega que conserve esos pendientes.
