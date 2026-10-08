[CmdletBinding()]
param([switch]$Register)
$ErrorActionPreference = 'Stop'
if (-not $Register) { Write-Host 'Görevi oluşturmak için: .\register-deploy-task.ps1 -Register'; exit 0 }
$taskName = 'TekstilTestCihazlari FTP Otomatik Yayin'
$script = Join-Path $PSScriptRoot 'watch-deploy.ps1'
$action = 'powershell.exe -NoProfile -WindowStyle Hidden -ExecutionPolicy Bypass -File "{0}"' -f $script
schtasks.exe /Create /TN $taskName /TR $action /SC ONLOGON /RL LIMITED /F | Out-Host
Write-Host "Görev oluşturuldu: $taskName"