$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$backupDir = Join-Path $projectRoot 'database\backups'
$timestamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$outputFile = Join-Path $backupDir "yserf-$timestamp.sql"

New-Item -ItemType Directory -Force $backupDir | Out-Null

& 'C:\xampp\mysql\bin\mysqldump.exe' -u root yserf | Set-Content -LiteralPath $outputFile -Encoding UTF8

Write-Output "Backup created: $outputFile"
