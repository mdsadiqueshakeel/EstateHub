$ErrorActionPreference = 'Stop'
$runtime = Join-Path $env:LOCALAPPDATA 'SiteForge'
$state = Join-Path $env:LOCALAPPDATA 'EstateHub'
New-Item -ItemType Directory -Force $state | Out-Null
function Test-EstatePort([int]$Port) {
    $client = [Net.Sockets.TcpClient]::new()
    try { $client.Connect('127.0.0.1', $Port); return $true }
    catch { return $false }
    finally { $client.Dispose() }
}
function Wait-EstatePort([int]$Port) {
    for ($i=0; $i -lt 60; $i++) {
        if (Test-EstatePort $Port) { return }
        Start-Sleep -Milliseconds 500
    }
    throw "Port $Port did not open. Check the local logs."
}
if (!(Test-EstatePort 3307)) {
    Start-Process -WindowStyle Hidden "$runtime\local\mysql-8.4.13.1-winx64\bin\mysqld.exe" -ArgumentList "--defaults-file=`"$runtime\my.ini`""
    Wait-EstatePort 3307
}
if (!(Test-EstatePort 8091)) {
    Start-Process -WindowStyle Hidden -WorkingDirectory $PSScriptRoot -FilePath "$runtime\php84\php.exe" -ArgumentList '-d zend_extension=php_opcache.dll -d opcache.enable_cli=1 -d opcache.revalidate_freq=0 -d SMTP=127.0.0.1 -d smtp_port=18025 -S 127.0.0.1:8091 router.php' -RedirectStandardError "$state\server.log"
    Wait-EstatePort 8091
}
$url = 'http://127.0.0.1:8091/'
if ((Invoke-WebRequest $url -UseBasicParsing).Content -notmatch 'EstateHub') { throw 'Check port 8091' }
$url



