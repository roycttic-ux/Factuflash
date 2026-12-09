# Cuentas de prueba locales — FactuFlash

Estas cuentas son para una base de desarrollo local. No existen en el sitio público y no sirven para la mesa hasta que se creen y se prueben en el entorno que se vaya a presentar.

## Web y API

En el archivo `.env` de `api/`, definí una clave local con `FACTUFLASH_DEMO_PASSWORD`. Luego, desde la carpeta `api`, ejecutá `php artisan migrate --seed`. El seeder crea o conserva estas cuentas:

| Perfil | Correo local | Relación |
|---|---|---|
| Titular (`owner`) | `test@example.com` | Comercio de prueba |
| Administrador (`admin`) | `admin@example.test` | Administración del sistema |
| Cajero (`cashier`) | `cajero@example.test` | Vinculado al titular mediante `owner_id` |
| Usuario general (`user`) | `usuario@example.test` | Cuenta de prueba |

Todas usan la clave que hayas configurado en `FACTUFLASH_DEMO_PASSWORD`. El seeder solo se ejecuta con `APP_ENV=local` o `APP_ENV=testing`; en una instalación local MySQL también verifica que `DB_HOST` apunte a `localhost`, `127.0.0.1`, `::1` o al servicio Docker `mysql`. No cargues esa clave en producción ni publiques el archivo `.env`.

Si un correo ya existe, `firstOrCreate` conserva la cuenta actual y no restablece su clave ni modifica su rol. Para cambiarla, actualizá esa cuenta desde el entorno local de forma controlada.

## Pruebas Android

El backend de integración móvil crea una sola cuenta titular, un producto y un cliente en una SQLite temporal bajo `factuflashmovil/.tools`. La prueba automatizada inicia sesión con datos ficticios y consulta la API local; no crea perfiles adicionales por rol ni cuentas para el sitio público. Consultá `FactuFlashMovil/tools/prepare-backend.php` y `tools/test-api-mobile.py` para el detalle técnico.

## Antes de una exposición

- Comprobá las cuentas en la instalación que vayas a mostrar.
- Usá datos ficticios y una base de evaluación separada.
- No uses ni compartas credenciales de producción.
- La existencia del seeder y las pruebas automatizadas no demuestra que estas cuentas estén disponibles en `factuflash.com.ar`.
