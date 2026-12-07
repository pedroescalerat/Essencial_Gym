param(
    [string]$OutputDirectory = (Join-Path $env:USERPROFILE 'EssencialBackups')
)

$ErrorActionPreference = 'Stop'
$backupConfig = 'C:\laragon\etc\apps\essencial\mysql-backup.cnf'
$mysqldump = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe'

if (-not (Test-Path -LiteralPath $backupConfig -PathType Leaf)) {
    throw "No existe el archivo privado de respaldo: $backupConfig"
}
if (-not (Test-Path -LiteralPath $mysqldump -PathType Leaf)) {
    throw "No se encontró mysqldump de Laragon: $mysqldump"
}

New-Item -ItemType Directory -Force -Path $OutputDirectory | Out-Null
$timestamp = Get-Date -Format 'yyyyMMdd_HHmmss'
$destination = Join-Path $OutputDirectory "gimnasio_db_$timestamp.sql"
& $mysqldump "--defaults-extra-file=$backupConfig" --single-transaction --routines --triggers --no-tablespaces gimnasio_db "--result-file=$destination"
if ($LASTEXITCODE -ne 0) {
    throw "Falló el respaldo. Revisa el log y el archivo parcial: $destination"
}

Write-Output "Respaldo creado: $destination"
