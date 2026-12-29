$ErrorActionPreference = "Stop"

Set-Location $PSScriptRoot

if (-not $env:DATABASE_URL) {

    if (Test-Path "config/local.php") {

        $env:DATABASE_URL = (
            php -r "echo require 'config/local.php';"
        ).Trim()

    } else {

        throw "Set the DATABASE_URL environment variable first."

    }
}

$dbHost = ([uri]$env:DATABASE_URL).Host

if (-not $dbHost) {
    throw "Invalid database connection URL."
}

$env:PGHOSTADDR = Resolve-DnsName -Name $dbHost -Type A |
    Where-Object { $_.Type -eq "A" } |
    Select-Object -First 1 -ExpandProperty IPAddress

if (-not $env:PGHOSTADDR) {
    throw "Unable to resolve database IPv4 address."
}

Write-Host "Starting Personal Expense Tracker..." -ForegroundColor Green
Write-Host "Open http://127.0.0.1:8000"

php -S 127.0.0.1:8000 -t public
