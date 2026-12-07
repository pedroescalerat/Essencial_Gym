param(
    [Parameter(Mandatory = $true)]
    [string]$BackupFile
)

$ErrorActionPreference = 'Stop'
$restoreConfig = 'C:\laragon\etc\apps\essencial\mysql-restore.cnf'
$mysql = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe'

if (-not (Test-Path -LiteralPath $BackupFile -PathType Leaf)) {
    throw "No existe el archivo de respaldo: $BackupFile"
}
if (-not (Test-Path -LiteralPath $restoreConfig -PathType Leaf)) {
    throw "Crea primero el archivo administrativo privado: $restoreConfig"
}
if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    throw "No se encontró el cliente MySQL de Laragon: $mysql"
}

$targetDatabase = 'gimnasio_db_restore_' + (Get-Date -Format 'yyyyMMdd_HHmmss')
$confirmation = Read-Host "Se creará una base NUEVA llamada $targetDatabase. Escribe RESTORE para continuar"
if ($confirmation -cne 'RESTORE') {
    throw 'Restauración cancelada. No se cambió ninguna base.'
}

& $mysql "--defaults-extra-file=$restoreConfig" --execute="CREATE DATABASE $targetDatabase CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci"
if ($LASTEXITCODE -ne 0) {
    throw "No se pudo crear la base de prueba $targetDatabase"
}

$startInfo = [System.Diagnostics.ProcessStartInfo]::new()
$startInfo.FileName = $mysql
$startInfo.Arguments = "--defaults-extra-file=`"$restoreConfig`" --default-character-set=utf8mb4 $targetDatabase"
$startInfo.UseShellExecute = $false
$startInfo.RedirectStandardInput = $true
$process = [System.Diagnostics.Process]::Start($startInfo)
$stream = [System.IO.File]::OpenRead((Resolve-Path -LiteralPath $BackupFile).Path)
try {
    $stream.CopyTo($process.StandardInput.BaseStream)
} finally {
    $stream.Dispose()
    $process.StandardInput.Close()
}
$process.WaitForExit()
if ($process.ExitCode -ne 0) {
    throw "Falló la importación. La base de prueba $targetDatabase puede estar incompleta; la base gimnasio_db no se modificó."
}

Write-Output "Restauración terminada en la base aislada $targetDatabase"
