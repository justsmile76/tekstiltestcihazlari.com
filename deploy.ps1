[CmdletBinding()]
param([switch]$Deploy, [switch]$IncludeVendor, [switch]$Quiet)

$ErrorActionPreference = 'Stop'
$ProjectRoot = $PSScriptRoot
$ConfigPath = Join-Path $ProjectRoot '.env.deploy.local'
$StatePath = Join-Path $ProjectRoot '.deploy-state.json'

function Get-Config {
    if (-not (Test-Path -LiteralPath $ConfigPath)) { throw "Deploy config was not found: $ConfigPath" }
    $config = @{}
    foreach ($line in Get-Content -LiteralPath $ConfigPath -Encoding UTF8) {
        $line = $line.Trim()
        if (-not $line -or $line.StartsWith('#')) { continue }
        $pair = $line.Split('=', 2)
        if ($pair.Count -eq 2) { $config[$pair[0].Trim()] = $pair[1].Trim() }
    }
    foreach ($key in 'DEPLOY_HOST','DEPLOY_PORT','DEPLOY_USER','DEPLOY_PASSWORD') {
        if (-not $config[$key]) { throw "Missing deploy setting: $key" }
    }
    return $config
}
function Get-RelativePath([System.IO.FileInfo]$File) { return $File.FullName.Substring($ProjectRoot.Length).TrimStart('\','/') -replace '\\','/' }
function Get-RemotePath([string]$RelativePath) {
    if ($RelativePath.StartsWith('public/')) { return $RelativePath.Substring(7) }
    return "app/$RelativePath"
}
function Is-Excluded([string]$Path) {
    $allowed = $Path -match '^(app|bootstrap|config|database/migrations|database/seeders|resources|routes|public)(/|$)' -or $Path -in @('artisan','composer.json','composer.lock') -or ($IncludeVendor -and $Path -match '^vendor(/|$)')
    if (-not $allowed) { return $true }
    return $Path -match '^bootstrap/cache/' -or $Path -match '^public/(hot|storage)(/|$)'
}
function Is-CopyFile([string]$Path) {
    $name = [System.IO.Path]::GetFileNameWithoutExtension($Path)
    return $name -match '(?i)(\s-\sCopy(?:\s-?\s*\d+)?|\s-\s\d+|\s\(\d+\))$'
}
function Read-State {
    if (-not (Test-Path -LiteralPath $StatePath)) { return @{} }
    $saved = Get-Content -LiteralPath $StatePath -Raw -Encoding UTF8 | ConvertFrom-Json
    $state = @{}
    if ($saved) { $saved.PSObject.Properties | ForEach-Object { $state[$_.Name] = $_.Value } }
    return $state
}
function New-FtpRequest([string]$Uri, [string]$Method, [hashtable]$Config) {
    $request = [System.Net.FtpWebRequest]::Create($Uri)
    $request.Method = $Method
    $request.Credentials = [System.Net.NetworkCredential]::new($Config.DEPLOY_USER, $Config.DEPLOY_PASSWORD)
    $request.UseBinary = $true; $request.UsePassive = $true; $request.KeepAlive = $false
    return $request
}
function Ensure-FtpDirectory([string]$Uri, [hashtable]$Config) {
    try { $response = (New-FtpRequest $Uri ([System.Net.WebRequestMethods+Ftp]::MakeDirectory) $Config).GetResponse(); $response.Close() }
    catch [System.Net.WebException] { if (-not $_.Exception.Response -or $_.Exception.Response.StatusCode -ne [System.Net.FtpStatusCode]::ActionNotTakenFileUnavailable) { throw } }
}
function Upload-File([System.IO.FileInfo]$File, [string]$RemotePath, [hashtable]$Config) {
    $base = 'ftp://{0}:{1}' -f $Config.DEPLOY_HOST, $Config.DEPLOY_PORT
    $parts = $RemotePath -split '/'; $directory = $base
    for ($i = 0; $i -lt $parts.Count - 1; $i++) { $directory += '/' + [Uri]::EscapeDataString($parts[$i]); Ensure-FtpDirectory $directory $Config }
    $uri = $directory + '/' + [Uri]::EscapeDataString($parts[-1])
    $request = New-FtpRequest $uri ([System.Net.WebRequestMethods+Ftp]::UploadFile) $Config
    $request.ContentLength = $File.Length
    $source = [System.IO.File]::OpenRead($File.FullName); $target = $request.GetRequestStream()
    try { $source.CopyTo($target) } finally { $source.Dispose(); $target.Dispose() }
    $response = $request.GetResponse(); $response.Close()
}
function Remove-RemoteFile([string]$RemotePath, [hashtable]$Config) {
    if ($RemotePath -match '(^|/)\.\.(/|$)' -or $RemotePath.StartsWith('/')) { throw "Unsafe remote path: $RemotePath" }
    $base = 'ftp://{0}:{1}' -f $Config.DEPLOY_HOST, $Config.DEPLOY_PORT
    $escapedParts = $RemotePath -split '/' | ForEach-Object { [Uri]::EscapeDataString($_) }
    $uri = $base + '/' + ($escapedParts -join '/')
    $request = New-FtpRequest $uri ([System.Net.WebRequestMethods+Ftp]::DeleteFile) $Config
    $response = $request.GetResponse(); $response.Close()
}

$config = Get-Config
$oldState = Read-State; $newState = @{}; $changed = @(); $removed = @()
Get-ChildItem -LiteralPath $ProjectRoot -Recurse -File | ForEach-Object {
    $relative = Get-RelativePath $_
    if (Is-Excluded $relative) { return }
    $hash = (Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash
    $newState[$relative] = $hash
    if ($oldState[$relative] -ne $hash) { $changed += [pscustomobject]@{ File = $_; Relative = $relative; Remote = Get-RemotePath $relative } }
}
foreach ($relative in $oldState.Keys) {
    if ($newState.ContainsKey($relative) -or (Is-Excluded $relative) -or -not (Is-CopyFile $relative)) { continue }
    $removed += [pscustomobject]@{ Relative = $relative; Remote = Get-RemotePath $relative }
}
if (-not $changed.Count -and -not $removed.Count) { Write-Host 'No deployable file has changed.'; exit 0 }
Write-Host "Changed file count: $($changed.Count)"
if (-not $Quiet) { $changed | ForEach-Object { Write-Host " - $($_.Relative) -> $($_.Remote)" } }
Write-Host "Removed file count: $($removed.Count)"
if (-not $Quiet) { $removed | ForEach-Object { Write-Host " - $($_.Relative) -> $($_.Remote)" } }
if (-not $Deploy) { Write-Host 'Dry run complete. Use .\deploy.ps1 -Deploy to synchronize.'; exit 0 }
foreach ($item in $changed) { Upload-File $item.File $item.Remote $config; if (-not $Quiet) { Write-Host "Uploaded: $($item.Remote)" } }
foreach ($item in $removed) { Remove-RemoteFile $item.Remote $config; if (-not $Quiet) { Write-Host "Removed: $($item.Remote)" } }
$newState | ConvertTo-Json | Set-Content -LiteralPath $StatePath -Encoding UTF8
Write-Host "Deployment complete: $($changed.Count) uploaded, $($removed.Count) removed."
