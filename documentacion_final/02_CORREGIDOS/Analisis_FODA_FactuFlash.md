# Análisis FODA — FactuFlash

Este FODA se armó con el software y los documentos locales revisados. Los puntos de oportunidad y amenaza son hipótesis de análisis, no resultados de un estudio de mercado amplio.

| Fortalezas | Debilidades |
|---|---|
| El sistema web reúne clientes, productos/stock, facturas, panel y exportaciones en una API compartida. | La aplicación Android actual se limita a consultas; no completa el flujo de emisión desde el teléfono. |
| Hay una aplicación Android Java y una interfaz web Vue que consumen la misma API Laravel; los repositorios están separados. | No se confirmó el inicio de sesión móvil con una cuenta real ni una prueba de uso en teléfono físico. |
| El backend valida y almacena imágenes y logos con persistencia Docker definida. | No hay evidencia de emisión de comprobantes autorizada en ARCA productivo. |
| La entrevista guardada en el trabajo original informa interés del comerciante en ahorrar tiempo y relacionar ventas con inventario. | La investigación de usuarios es reducida: el trabajo describe una entrevista y otro borrador menciona cinco respuestas de encuesta. No alcanza para generalizar. |
| El sitio web se desplegó al VPS el 9/12/2026; Nginx y migraciones pasaron las verificaciones del despliegue y las páginas públicas respondieron desde Internet. | La validación pública comprobó páginas y una ruta de API protegida, pero no operaciones autenticadas; el APK es de depuración y requiere prueba física y de aceptación. |

| Oportunidades (hipótesis) | Amenazas/riesgos externos (a validar) |
|---|---|
| Profundizar con comercios pequeños que hoy combinan facturación y planillas, sin asumir que todos tienen la misma necesidad. | Cambios de reglas, servicios o credenciales fiscales pueden afectar la integración ARCA. |
| Mejorar el uso móvil de consulta y priorizar nuevas funciones solo después de observar a usuarios. | Dependencia de disponibilidad de Internet, del proveedor de pagos y de servicios externos consultados. |
| Explorar recordatorios de vencimientos como propuesta surgida en la entrevista; antes hay que diseñarlos y construirlos. | Exposición de datos si fallan permisos, certificados, cuentas o respaldos. |
| Mostrar el producto con un flujo verificable y una cuenta temporal para evaluación. | La volatilidad económica mencionada en la propuesta puede cambiar costos, precios y expectativas; requiere revisar supuestos. |

## Acciones recomendadas

1. Resolver primero pruebas y acceso a una demo para que el producto se pueda evaluar.
2. No presentar recordatorios, conciliación automática o facturación móvil como funciones existentes.
3. Obtener más evidencia antes de decidir mercado objetivo, precios y alcance.
4. Completar el control de respaldos de base y archivos y probar una restauración aislada.
5. Revalidar ARCA y pagos en sus entornos correspondientes antes de afirmar integración productiva.
El repositorio Android y el APK de evaluación están publicados: https://github.com/roycttic-ux/FactuFlashMovil y https://github.com/roycttic-ux/FactuFlashMovil/actions/runs/47356934406. La portada de la demo responde; eso no confirma los flujos autenticados ni el funcionamiento en producción. La instalación del APK en un dispositivo sigue pendiente.
