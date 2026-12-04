# Especificaciones de seguridad — FactuFlash

Este documento registra controles que aparecen en el código o en la infraestructura y aspectos que deben probarse. No es una certificación de seguridad.

## Controles observados

| Área | Evidencia del proyecto | Alcance |
|---|---|---|
| Acceso API | Laravel Sanctum, token Bearer y middleware en rutas protegidas. | Probar acceso con y sin sesión y por perfil. |
| Autorización de recursos | Consultas de clientes/productos/facturas se limitan al propietario en controladores revisados. | Revisar cada endpoint y permisos de administrador/operador. |
| Transporte Android | La app usa HTTPS por defecto; el permiso de tráfico claro está condicionado a la variante debug. | La instalación pública debe tener un certificado válido y configuración vigente. |
| Credenciales locales | `.gitignore` móvil excluye `.env*`, almacenes de firma, propiedades de firma, logs, `local.properties` y `.tools`. | Verificar de nuevo antes de cada publicación. |
| Imágenes | Validación de tipo y tamaño en endpoints de productos; límite documentado de 2 MB por archivo. | Revisar tipos reales detectados por servidor y permisos de lectura. |
| Token móvil | La app guarda token en preferencias privadas y lo elimina en salida/expiración según el flujo revisado. | Falta prueba dinámica en teléfono. |
| Persistencia | MySQL y archivos de usuario usan volúmenes separados. | Deben respaldarse y restaurarse ambos; no hay restauración demostrada. |

## Reglas para la entrega y demostración

1. Usar cuentas de evaluación sin información personal real.
2. No publicar contraseñas, tokens Bearer, claves privadas, `.env` ni certificados.
3. No incluir credenciales de prueba en una captura o en un documento público.
4. No probar emisión real de comprobantes ni cobros con datos productivos para una demostración académica.
5. Compartir credenciales temporales por el canal que indique la institución y cambiarlas/desactivarlas después.
6. No afirmar que HTTPS, copias, restauraciones, roles o emisión fiscal están validados hasta guardar la evidencia de esas pruebas.

## Validaciones pendientes

- Matriz de permisos para usuario propietario, operador/cajero y administrador.
- Rechazo de llamadas sin token y de acceso a registros de otra cuenta.
- Caducidad/revocación de tokens.
- Revisión de límites de subida y tipos MIME con archivos válidos e inválidos.
- Restauración de `db_data` y `api_storage` en un entorno aislado.
- Confirmación externa de certificados TLS y configuración final del dominio.
- Análisis de dependencias y revisión de secretos antes de publicar el repositorio móvil.
