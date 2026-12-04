# Manual de usuario — FactuFlash

**Edición:** 4 de diciembre de 2026  
**Alcance:** aplicación web y aplicación móvil de consulta. Los pasos describen las pantallas y funciones presentes en el código revisado. Para usar datos reales se necesita una cuenta habilitada y una instancia accesible.

## 1. Acceso web

1. Abrí la dirección web que indique la institución o la persona administradora.
2. Ingresá el correo y la contraseña de una cuenta activa.
3. Si no tenés cuenta, usá la opción de registro de la pantalla. La disponibilidad del registro puede depender de los controles del servidor.
4. Al terminar, usá el menú de cuenta para cerrar la sesión.

No uses las cuentas de prueba locales contra producción. No compartas capturas que muestren contraseñas, tokens, CUIT u otra información real.

## 2. Navegación web

El menú de la aplicación contiene accesos a panel, facturas, productos, clientes, empleados/cajas, suscripción, configuración, catálogo web y soporte. El acceso a administración está reservado a la cuenta que el sistema autoriza. Las opciones visibles dependen del perfil.

### Panel

El panel presenta indicadores resumidos de la cuenta. Si no hay datos cargados, algunos indicadores pueden aparecer en cero o vacíos. La pantalla no reemplaza el detalle de facturas.

### Productos

Desde Productos se consultan los artículos y su información comercial. La interfaz web permite administrar productos; el código API admite imágenes de hasta 2 MB en formatos JPG, JPEG, PNG, WebP o GIF. Al guardar una imagen, el servidor conserva el archivo y registra su ruta.

### Clientes

Desde Clientes se consulta y administra el padrón. La consulta externa de datos fiscales puede depender de disponibilidad y de la información ingresada.

### Facturas

Desde Facturas se consulta el listado y se accede al detalle. El sistema también dispone de una salida PDF. Un PDF descargado no prueba por sí solo que ARCA haya autorizado el comprobante. La emisión fiscal depende de la configuración y credenciales correspondientes.

### Catálogo, caja, personal y configuración

Las opciones aparecen según el rol. La configuración puede incluir datos de la empresa y la carga de su logo. El personal/caja y el catálogo web tienen módulos propios. Si una opción no aparece, solicitá que se revise el permiso de la cuenta.

### Suscripción y soporte

La pantalla de suscripción muestra el flujo definido por la instalación. El estado final del pago depende del proveedor y del entorno. Soporte permite ver la información ofrecida por esa versión de la aplicación.

## 3. Uso de FactuFlash Móvil

1. Instalá `FactuFlash-Movil-debug-es-2026-12-04.apk` en un Android 7.0 o superior y habilitá la instalación solicitada por el teléfono.
2. Conectá el dispositivo a Internet.
3. Iniciá sesión con una cuenta habilitada para la API.
4. En el panel podés consultar indicadores y usar «Actualizar datos».
5. Abrí Productos, Clientes o Facturas para consultar sus listados.
6. Usá el botón de regreso para volver al panel y el control de salida para cerrar sesión.
7. Para crear una cuenta, elegí el registro; la app abre el formulario web seguro en el navegador. Al terminar, volvé a la app.

La versión móvil revisada es de consulta. No permite crear ni emitir facturas ni administrar fotos. No almacena las imágenes del comercio en el dispositivo.

## 4. Imágenes y privacidad

- **Web:** las imágenes de producto se guardan en `api/storage/app/public/products/` y los logos de empresa en `api/storage/app/public/logos/`.
- **Servidor Docker:** el volumen persistente `api_storage` contiene esos archivos. La base guarda las rutas; no los bytes de cada imagen.
- **Android:** el logo gráfico está dentro del APK como recurso de la aplicación. No existe carga desde cámara o galería.

## 5. Ayuda y errores comunes

- **No inicia sesión:** revisá correo, contraseña, conexión y estado de la cuenta. No envíes la contraseña por capturas.
- **La lista no carga:** verificá Internet y si la cuenta puede consultar datos en el servidor.
- **Sesión vencida:** volvé al acceso e iniciá sesión nuevamente.
- **Pago o emisión fiscal:** no repitas la operación a ciegas; consultá el estado en la web y con la persona administradora antes de volver a enviarla.
- **No aparece un menú:** puede depender del rol asignado.

## 6. Límites conocidos

La aplicación móvil requiere comunicación con la API y no ofrece operación sin conexión. La prueba de uso en dispositivo queda pendiente; la compilación local del APK está documentada en `factuflashmovil/docs/VALIDACION.md`.
