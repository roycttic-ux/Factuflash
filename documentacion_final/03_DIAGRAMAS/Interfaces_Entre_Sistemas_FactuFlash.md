# Interfaces entre sistemas — FactuFlash

**Fuente:** rutas de `api/routes/api.php` y clientes web/Android revisados el 4 de diciembre de 2026. La lista resume contratos observados; para payloads completos se deben consultar validaciones y recursos de cada controlador. La base URL depende del entorno.

## Esquema

- **Web → API:** aplicación Vue consume la API Laravel mediante peticiones HTTP; las rutas privadas están agrupadas bajo autenticación Sanctum.
- **Android → API:** cliente Java utiliza Retrofit/Gson. Inicia sesión y luego consulta los datos habilitados para el usuario.
- **API → MySQL:** Laravel persiste entidades comerciales. Docker Compose configura MySQL 8.0.
- **API → almacenamiento público:** logos y fotos se guardan en el disco público de Laravel; el volumen `api_storage` persiste los archivos en Docker.
- **API → terceros:** existen módulos/rutas para ARCA, Mercado Pago y consulta de padrón/índice. La presencia del código no demuestra disponibilidad de credenciales ni aprobación productiva.

## Operaciones observadas

| Área | Método y ruta | Acceso/uso |
|---|---|---|
| Sesión | `POST /auth/login`, `POST /auth/register` | Públicas con limitación de frecuencia |
| Sesión | `POST /auth/logout`, `GET /auth/me` | Protegidas por Sanctum |
| Panel | `GET /dashboard/stats` | Protegida; datos del usuario autenticado |
| Productos | `GET/POST /products`, `GET/PUT/DELETE /products/{id}` | Protegidas; CRUD web. Android consulta listados |
| Productos | `GET /products/low-stock`, `POST /products/inflation` | Protegidas |
| Clientes | `GET/POST /customers`, `GET/PUT/DELETE /customers/{id}` | Protegidas |
| Padrón | `GET /padron/{cuit}` | Protegida; consulta externa sujeta a disponibilidad |
| Facturas | `GET/POST /invoices`, `GET/DELETE /invoices/{id}` | Protegidas; la autorización fiscal requiere validar la integración |
| Archivos | `GET /invoices/{id}/pdf`, `GET /invoices/export/excel`, `GET /invoices/export/zip` | Protegidas |
| Configuración | `GET/PUT /settings`, `POST /settings/logo` | Protegidas |
| ARCA | `/arca/status`, `/arca/tribute-types`, `/arca/csr`, `/arca/cert`, `/arca/reset` | Protegidas; estado productivo no confirmado |
| Pagos/suscripción | `/mp/*`, `/pos-devices/*`, `/subscription/*` | Rutas de integración; probar con credenciales de prueba |
| Catálogo | `GET /public/catalog/{userId}` | Pública según ruta; no requiere iniciar sesión |

## Errores y seguridad

Las respuestas concretas dependen de validación, middleware y proveedor. Usar HTTPS fuera del entorno local; no incluir tokens, certificados ni contraseñas en ejemplos públicos. En Android, la sesión se envía mediante el mecanismo configurado por Retrofit. No se documentan payloads ni códigos de error que no estén verificados en cada controlador.
