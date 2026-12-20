# Run this launcher from the project folder. Secrets stay out of command history.
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$settings = Join-Path $env:LOCALAPPDATA 'AresPassage'
New-Item -ItemType Directory -Path $settings -Force | Out-Null
$env:ARES_SETTINGS = Join-Path $settings 'reader.key'
$php = (Get-Command php.exe).Source
$options = @('-d',"session.save_path=$settings")
# Windows PHP zip installations often ship with the driver disabled.
if (-not (& $php -m | Select-String '^pdo_mysql$')) {
    $ext = Join-Path (Split-Path $php) 'ext'
    $options += @('-d',"extension_dir=$ext",'-d','extension=pdo_mysql')
}
function Read-AresSecret($prompt) {
    $value = Read-Host $prompt -AsSecureString
    return [System.Net.NetworkCredential]::new('', $value).Password
}
try {
    if (!(Test-Path $env:ARES_SETTINGS)) {
        $env:ARES_DB_USER = 'root'
        $env:ARES_DB_PASSWORD = Read-AresSecret 'Enter your local MySQL root password'
        $env:ARES_NEW_PASSWORD = Read-AresSecret 'Choose a separate password for mchen (12-72 ASCII characters)'
        $confirm = Read-AresSecret 'Repeat the employee password'
        if ($confirm -cne $env:ARES_NEW_PASSWORD) { throw 'Employee passwords did not match.' }
        & $php @options setup.php
        if ($LASTEXITCODE -ne 0) { throw 'Setup did not finish.' }
    }
    # The web server never receives the root or employee password.
    $env:ARES_NEW_PASSWORD = $null
    $env:ARES_DB_USER = 'ares_crew_reader'
    $env:ARES_DB_PASSWORD = (Get-Content $env:ARES_SETTINGS -Raw).Trim()
    Write-Host 'Open http://127.0.0.1:8000/ for the trip planner. Employee ID: mchen. Stop with Ctrl+C.'
    & $php @options -S 127.0.0.1:8000
} finally {
    $env:ARES_DB_PASSWORD = $null
    $env:ARES_NEW_PASSWORD = $null
    $env:ARES_DB_USER = $null
}
