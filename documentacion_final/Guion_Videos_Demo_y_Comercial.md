# Guion para los videos de FactuFlash

Este guion prepara la grabación; no reemplaza los videos ni demuestra funciones que todavía no se probaron. La lista de entregables pide una demostración del funcionamiento y una pieza comercial. Pueden grabarse en español, con datos ficticios.

## Antes de grabar

- Usar una instalación de prueba con datos inventados y sin conexión a ARCA.
- Ocultar correos, contraseñas, tokens, direcciones personales y notificaciones del sistema.
- Grabar la versión que realmente se va a mostrar y anotar su versión y entorno.
- En Android, mostrar solo consultas: la app permite ver el panel, productos, clientes y facturas; no las crea ni modifica.
- No decir que la emisión fiscal está operativa. La validación real ante ARCA está pendiente.

## Video de demostración — 1 a 2 minutos

1. **Inicio (5–10 s):** mostrar el nombre FactuFlash y aclarar que se usa un entorno de prueba.
2. **Acceso web (10 s):** iniciar sesión con una cuenta temporal. No dejar visible el correo ni la contraseña.
3. **Gestión web (35–50 s):** mostrar el panel y recorrer productos, clientes y facturas. Si se crea una factura durante la grabación, usar un cliente y productos ficticios, y dejar claro que no se envía a ARCA.
4. **Consulta en Android (20–30 s):** abrir la app, entrar al panel y consultar productos, clientes y facturas. No mostrar credenciales.
5. **Cierre (5–10 s):** explicar que la app móvil consulta la API del sistema web y que la emisión fiscal requiere validación adicional.

**No grabar todavía la demo pública:** al 4 de diciembre de 2026, su pantalla de acceso seguía desactualizada y no se habían probado operaciones con una cuenta pública. Primero hay que corregir el despliegue y comprobar el acceso.

## Video comercial — 30 a 45 segundos

**Locución propuesta**

> FactuFlash reúne la gestión diaria de tu negocio en una aplicación web. Consultá productos, clientes y facturas desde el sistema, y revisá esa información también desde la app para Android. La app móvil se conecta a la API de FactuFlash y está pensada para consultar el panel, los productos, los clientes y las facturas. FactuFlash: tu negocio, en orden.

**Imágenes sugeridas**

- Logo real del proyecto y pantalla web auténtica.
- Recorrido breve por productos, clientes y facturas con datos ficticios.
- Pantallas reales de Android, sin mostrar credenciales.
- Cierre con los dos repositorios del proyecto, si el video es para la mesa de evaluación.

No agregar testimonios, cifras de ahorro, cantidad de usuarios, emisión ante ARCA ni funciones que no se hayan comprobado.

## Estado

El guion está preparado, pero **los videos siguen pendientes**. La prueba instrumentada de Android en GitHub Actions completó un recorrido en emulador contra una API local con datos ficticios. No equivale a una grabación revisada ni a una prueba en teléfono físico.
