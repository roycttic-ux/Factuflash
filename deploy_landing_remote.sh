#!/usr/bin/env bash
# Publica SOLO la landing estatica (index.html, style.css, main.js) en el contenedor Nginx.
# No toca la API, la base de datos, el .env, los certificados ni las imagenes Docker.
# Si una comprobacion falla, restaura los archivos anteriores.
set -Eeuo pipefail
dir="${1:?carpeta con los archivos nuevos requerida}"
ts="$(basename "$dir")"
c=factuflash_nginx
web=/var/www/html/landing
files=(index.html style.css main.js)
cd /home/ubuntu/sistemafacturacion
backup="$HOME/factuflash-backups/landing-$ts"
mkdir -p "$backup"

echo "Comprobando archivos nuevos"
for f in "${files[@]}"; do test -s "$dir/$f"; done
grep -q 'single-plan' "$dir/index.html"
grep -q 'billing-amount' "$dir/main.js"
[[ "$(docker inspect -f '{{.State.Running}}' "$c")" == true ]]

echo "Respaldando la landing actual en $backup"
for f in "${files[@]}"; do docker cp "$c:$web/$f" "$backup/$f"; done
for f in "${files[@]}"; do cp "frontend/landing/$f" "$backup/src-$f" 2>/dev/null || true; done

restore() {
  code=$?
  trap - ERR
  echo "LANDING_FAILED code=$code: restaurando la landing anterior" >&2
  for f in "${files[@]}"; do docker cp "$backup/$f" "$c:$web/$f" || true; done
  docker exec "$c" chmod a+r "$web/index.html" "$web/style.css" "$web/main.js" || true
  exit "$code"
}
trap restore ERR

echo "Copiando la landing nueva"
for f in "${files[@]}"; do docker cp "$dir/$f" "$c:$web/$f"; done
docker exec "$c" chmod a+r "$web/index.html" "$web/style.css" "$web/main.js"

echo "Verificando el sitio"
get() { curl -fsSk --resolve factuflash.com.ar:443:127.0.0.1 "https://factuflash.com.ar$1"; }
get / | grep -q 'single-plan'
get '/style.css?v=20261221-plan1' | grep -q 'plan-divider'
get /main.js | grep -q 'billing-amount'
get /factuflash-logo.svg >/dev/null
get /app/ >/dev/null
trap - ERR

# Deja el codigo del servidor igual a lo publicado, para que un futuro build no lo revierta.
for f in "${files[@]}"; do cp "$dir/$f" "frontend/landing/$f"; done
echo "LANDING_OK backup=$backup"
