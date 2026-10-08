[CmdletBinding()]
param()
$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$watcher = [System.IO.FileSystemWatcher]::new($root, '*')
$watcher.IncludeSubdirectories = $true; $watcher.EnableRaisingEvents = $true
$events = 'Changed','Created','Deleted','Renamed' | ForEach-Object { Register-ObjectEvent -InputObject $watcher -EventName $_ -SourceIdentifier "TekstilDeploy_$_" }
$lastRun = [datetime]::MinValue
Write-Host 'Otomatik deploy izleyicisi çalışıyor. Durdurmak için Ctrl+C.'
try {
    while ($true) {
        $event = Wait-Event -Timeout 1
        if (-not $event) { continue }
        $path = $event.SourceEventArgs.Name -replace '\\','/'
        Remove-Event -EventIdentifier $event.EventIdentifier
        if ($path -match '(^|/)(\.git|vendor|node_modules|storage|\.env|\.deploy-state\.json)(/|$)') { continue }
        if (((Get-Date) - $lastRun).TotalSeconds -lt 3) { continue }
        $lastRun = Get-Date
        Start-Sleep -Seconds 2
        Write-Host "Değişiklik algılandı: $path"
        & (Join-Path $root 'deploy.ps1') -Deploy
    }
} finally { $watcher.Dispose(); $events | ForEach-Object { Unregister-Event -SubscriptionId $_.Id -ErrorAction SilentlyContinue } }