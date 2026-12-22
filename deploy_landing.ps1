param([string]$VpsHost = $env:VPS_HOST)
# Publica solo la landing (frontend/landing) en el VPS. No sube la API ni ejecuta migraciones.
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if ([string]::IsNullOrWhiteSpace($VpsHost)) { throw 'Define VPS_HOST o usa -VpsHost antes de publicar.' }
$ts = Get-Date -Format 'yyyyMMdd-HHmmss'
$remoteDir = "/tmp/ff-landing-$ts"
$files = @('frontend/landing/index.html', 'frontend/landing/style.css', 'frontend/landing/main.js', 'deploy_landing_remote.sh')
foreach ($f in $files) { if (-not (Test-Path $f)) { throw "Falta el archivo $f" } }

& ssh -o BatchMode=yes -o ConnectTimeout=15 "ubuntu@$VpsHost" "mkdir -p $remoteDir"
if ($LASTEXITCODE -ne 0) { throw 'No se pudo conectar por SSH al VPS.' }
& scp -O -o BatchMode=yes -o ConnectTimeout=15 @files "ubuntu@${VpsHost}:$remoteDir/"
if ($LASTEXITCODE -ne 0) { throw 'Fallo la transferencia de archivos.' }
& ssh -o BatchMode=yes "ubuntu@$VpsHost" "sed -i 's/\r`$//' $remoteDir/deploy_landing_remote.sh && bash $remoteDir/deploy_landing_remote.sh $remoteDir"
if ($LASTEXITCODE -ne 0) { throw 'La publicacion fallo. Si llego a copiar archivos, el script restauro la landing anterior. Revisa el mensaje de arriba.' }
Write-Host 'Landing publicada. Abri https://factuflash.com.ar/#planes y recarga con Ctrl+F5.'
