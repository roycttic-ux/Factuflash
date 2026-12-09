# Manual de instalación — FactuFlash

**Edición:** 4 de diciembre de 2026  
**Componentes:** web/API en `sistemafacturacion` y aplicación Android en `factuflashmovil`. Son proyectos independientes y deben conservar repositorios separados.

## 1. Requisitos

### Web y API

- Docker y Docker Compose compatibles con el archivo del proyecto.
- Acceso al código del repositorio web: `https://github.com/roycttic-ux/Factuflash`.
- Archivo `.env` privado con valores propios de la instalación. No copiar secretos desde este documento ni subirlos a Git.
- Dominio, DNS y certificados válidos si se publica por HTTPS.

La composición actual declara MySQL 8.0, PHP-FPM 8.2 para Laravel, Nginx y una interfaz Vue compilada. Revisar los README y la configuración del repositorio porque el entorno público puede diferir.

Para preparar usuarios ficticios en desarrollo, seguí [`05_Cuentas_Prueba_Locales.md`](../05_Cuentas_Prueba_Locales.md). El seeder se limita a `local` y `testing`; no lo ejecutes contra una instalación productiva.

### Android

- Android Studio o JDK 21 con Android SDK 36.1.
- Un dispositivo con Android 7.0 o posterior para instalar el APK.
- Conexión a Internet para consultar la API.

## 2. Instalar y levantar el sistema web en un entorno autorizado

1. Cloná el repositorio web y entrá a su carpeta raíz.
2. Prepará el `.env` requerido por Docker Compose con valores propios. Protegé claves de base, `APP_KEY`, credenciales fiscales y de pago.
3. Revisá `docker-compose.yml`, el nombre del dominio y los certificados antes de levantar contenedores. La configuración actual publica los puertos 80 y 443 y monta almacenamiento persistente.
4. Desde PowerShell o una terminal en la raíz ejecutá:

```bash
docker compose config
docker compose up -d --build
docker compose ps
```

5. Revisá los registros de `api`, `nginx` y `mysql`. Confirmá el estado de migraciones con la persona responsable antes de ejecutar cambios en producción.
6. Abrí la raíz del dominio para la landing y `/app/` para la aplicación. Las rutas exactas dependen del dominio configurado.
7. Probá acceso con una cuenta de evaluación y datos no reales. No uses producción para una prueba que crea o modifica datos.

El repositorio contiene un `GUIA_DESPLIEGUE.md` con pasos de VPS. El último flujo de GitHub Actions falló en la copia SCP: el registro indica que no recibió una clave SSH ni una contraseña, por lo que no llegó a instalar o compilar en el servidor. El flujo se actualizó para aceptar contraseña (`VPS_PASSWORD`) o clave privada (`VPS_SSH_KEY`), con `VPS_HOST` obligatorio y `VPS_SSH_PASSPHRASE` opcional. Configurar esos datos en Settings → Secrets and variables → Actions; después, reintentar y comprobar el sitio antes de presentarlo como desplegado. El despliegue aún no está verificado como exitoso; no uses scripts de producción sin revisar sus efectos y contar con un respaldo.

## 3. Instalar FactuFlash Móvil

### Opción A: instalar el APK disponible

1. Descargá el [APK de evaluación desde GitHub](https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406) o usá la copia local `C:\xampp\htdocs\factuflashmovil\releases\FactuFlash-Movil-debug-es-2026-12-04.apk`.
2. Abrí el archivo desde el teléfono y autorizá la instalación para esa fuente si Android lo solicita.
3. Iniciá la app, conectate a Internet e ingresá con una cuenta habilitada.

El archivo es un APK de depuración. Está publicado para evaluación, pero no está firmado para distribución en una tienda. La instalación y prueba en un dispositivo todavía están pendientes.

### Opción B: compilar desde el código

Desde PowerShell, dentro de `C:\xampp\htdocs\factuflashmovil`:

```powershell
./build-local.ps1
```

El APK se crea en `app/build/outputs/apk/debug/app-debug.apk`. El script también ejecuta las tareas unitarias y lint configuradas. Para generar un release se necesita configurar y proteger una firma; el release actual no está firmado para distribución.

## 4. Pruebas locales de integración

La app y el backend tienen scripts de prueba que usan una instancia Laravel aislada con SQLite en `.tools`. Antes de iniciarlos, leé `factuflashmovil/README.md` y `docs/VALIDACION.md`. Esa instancia de prueba no equivale a producción ni modifica la base MySQL habitual. La URL especial `10.0.2.2` sirve desde el emulador Android para alcanzar el host.

## 5. Persistencia y copias de seguridad

- MySQL persiste en el volumen Docker `db_data`.
- Archivos públicos de Laravel, incluidos logos e imágenes de producto, persisten en `api_storage`.
- Un respaldo completo necesita proteger ambos volúmenes. Un dump de MySQL no contiene las imágenes.
- Antes de actualizar o migrar, hacer un respaldo verificable. La guía de despliegue indica que el script genera un SQL, pero no restaura automáticamente la base si una actualización falla.
- La restauración debe probarse en un entorno aislado antes de depender del respaldo.

## 6. Desinstalación de Android

Desinstalá «FactuFlash Móvil» desde Ajustes de Android. Esto elimina la aplicación local y sus preferencias de sesión. Los datos de negocio permanecen en el servidor.

## 7. Seguridad

Nunca publiques `.env`, claves, certificados ARCA, llaves de firma ni contraseñas. No almacenes credenciales de producción en el código. Entregá cuentas temporales por el canal que indique la institución y desactivalas al terminar la evaluación.
**APK Android de evaluación**

Descargá la versión de evaluación desde https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406. Es un APK de depuración para Android 7.0 o superior; requiere Internet y una cuenta habilitada en el servidor. Android puede pedir autorización para instalar aplicaciones descargadas fuera de la tienda. La CI incluye una prueba automatizada de interfaz en emulador contra API local; falta instalarla en un teléfono y probarla contra un servidor real. No es una versión de tienda. Para compilar el proyecto desde código, abrí el repositorio Android https://github.com/roycttic-ux/FactuFlashMovil en Android Studio.
