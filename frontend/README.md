# Aplicación web de FactuFlash

Este directorio contiene la interfaz de usuario. Está construida con Vue 3, TypeScript y Vite.

## Requisitos

- Node.js 20.19.x en la rama 20, o 22.12 o superior.
- npm.
- La API de Laravel funcionando en `http://localhost:8000`.

## Desarrollo local

Desde este directorio:

```powershell
npm ci
npm run dev
```

Vite queda en `http://localhost:5173`. Las solicitudes que empiezan con `/api` se envían a `http://localhost:8000`; esa regla está en `vite.config.ts`. No hace falta configurar `VITE_API_URL`.

Para compilar la interfaz:

```powershell
npm run build
```

El archivo compilado queda en `dist/`. En el despliegue Docker, `Dockerfile.nginx` compila esta interfaz y copia el resultado a Nginx.

La aplicación móvil es otro proyecto y no forma parte de este directorio.
