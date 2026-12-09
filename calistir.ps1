param([switch]$CheckOnly)

$ErrorActionPreference = 'Stop'
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
Set-Location $PSScriptRoot

function Find-WorkingPhp {
    $cmd = Get-Command php -ErrorAction SilentlyContinue
    if ($cmd) {
        & $cmd.Source -r "exit((version_compare(PHP_VERSION, '8.2.0', '>=') && extension_loaded('pdo_sqlite') && extension_loaded('mbstring') && extension_loaded('openssl')) ? 0 : 1);" 2>$null
        if ($LASTEXITCODE -eq 0) {
            return $cmd.Source
        }
    }

    $localPhp = Join-Path $env:LOCALAPPDATA "LaravelDemoPHP\php.exe"
    if (Test-Path $localPhp) {
        return $localPhp
    }
    return $null
}

function Install-PortablePhp {
    $phpDir = Join-Path $env:LOCALAPPDATA "LaravelDemoPHP"
    New-Item -ItemType Directory -Force -Path $phpDir | Out-Null

    $zipPath = Join-Path $phpDir "php.zip"
    $caPath = Join-Path $phpDir "cacert.pem"
    $composerPath = Join-Path $phpDir "composer.phar"

    Write-Host "[1/4] Bilgisayarda uygun PHP bulunamadi. Tasinabilir PHP 8.3 indiriliyor (yalnizca ilk seferde)..." -ForegroundColor Cyan
    [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
    Invoke-WebRequest -Uri "https://windows.php.net/downloads/releases/php-8.3.37-Win32-vs16-x64.zip" -OutFile $zipPath -Headers @{"User-Agent"="Mozilla/5.0"} -UseBasicParsing
    Expand-Archive -Path $zipPath -DestinationPath $phpDir -Force
    Remove-Item $zipPath -Force

    Invoke-WebRequest -Uri "https://curl.se/ca/cacert.pem" -OutFile $caPath -UseBasicParsing
    Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile $composerPath -UseBasicParsing

    $iniContent = Get-Content (Join-Path $phpDir "php.ini-development") -Raw
    $iniContent = $iniContent -replace ';extension_dir = "ext"', 'extension_dir = "ext"'
    foreach ($ext in @('curl', 'fileinfo', 'mbstring', 'openssl', 'pdo_sqlite', 'sqlite3', 'zip')) {
        $iniContent = $iniContent -replace ";extension=$ext", "extension=$ext"
    }
    $iniContent = $iniContent -replace ';curl.cainfo =', "curl.cainfo = `"$caPath`""
    $iniContent = $iniContent -replace ';openssl.cafile=', "openssl.cafile = `"$caPath`""
    [System.IO.File]::WriteAllText((Join-Path $phpDir "php.ini"), $iniContent, [System.Text.UTF8Encoding]::new($false))

    return (Join-Path $phpDir "php.exe")
}

function Get-ComposerRunner([string]$phpExe) {
    $sysComposer = Get-Command composer -ErrorAction SilentlyContinue
    if ($sysComposer) {
        return @{ Mode = "cmd"; Path = $sysComposer.Source }
    }
    $localComposer = Join-Path (Split-Path $phpExe -Parent) "composer.phar"
    if (-not (Test-Path $localComposer)) {
        Write-Host "Composer indiriliyor..." -ForegroundColor Cyan
        [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
        Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile $localComposer -UseBasicParsing
    }
    return @{ Mode = "phar"; Path = $localComposer }
}

function Get-FreePort([int]$startPort = 8000) {
    for ($p = $startPort; $p -le ($startPort + 15); $p++) {
        $listener = $null
        try {
            $listener = [System.Net.Sockets.TcpListener]::new([System.Net.IPAddress]::Loopback, $p)
            $listener.Start()
            return $p
        } catch {
            continue
        } finally {
            if ($listener) { $listener.Stop() }
        }
    }
    return $startPort
}

try {
    Write-Host "============================================================" -ForegroundColor Blue
    Write-Host "  Laravel Tasarim Desenleri Uygulamasi - Otomatik Baslatici" -ForegroundColor White
    Write-Host "============================================================" -ForegroundColor Blue
    Write-Host ""

    $phpExe = Find-WorkingPhp
    if (-not $phpExe) {
        $phpExe = Install-PortablePhp
    } else {
        Write-Host "[1/4] PHP hazir: $phpExe" -ForegroundColor Green
    }

    if (-not (Test-Path (Join-Path $PSScriptRoot "vendor\autoload.php"))) {
        Write-Host "[2/4] Proje paketleri yukleniyor (composer install)..." -ForegroundColor Cyan
        $comp = Get-ComposerRunner $phpExe
        if ($comp.Mode -eq "cmd") {
            & $comp.Path install --no-interaction
        } else {
            & $phpExe $comp.Path install --no-interaction
        }
        if ($LASTEXITCODE -ne 0) { throw "Composer install basarisiz oldu." }
    } else {
        Write-Host "[2/4] Proje paketleri (vendor) hazir." -ForegroundColor Green
    }

    $envPath = Join-Path $PSScriptRoot ".env"
    if (-not (Test-Path $envPath)) {
        Write-Host "[3/4] Ortam dosyasi (.env) ve uygulama anahtari olusturuluyor..." -ForegroundColor Cyan
        Copy-Item (Join-Path $PSScriptRoot ".env.example") $envPath -Force
        & $phpExe artisan key:generate --no-interaction
        if ($LASTEXITCODE -ne 0) { throw "key:generate basarisiz oldu." }
    } else {
        Write-Host "[3/4] Ortam dosyasi (.env) hazir." -ForegroundColor Green
    }

    $dbPath = Join-Path $PSScriptRoot "database\database.sqlite"
    if (-not (Test-Path $dbPath)) {
        New-Item -ItemType File -Force -Path $dbPath | Out-Null
    }
    Write-Host "[4/4] Veritabani ve ornek veriler kontrol ediliyor..." -ForegroundColor Cyan
    & $phpExe artisan migrate --seed --force --no-interaction
    if ($LASTEXITCODE -ne 0) { throw "Veritabani hazirlama (migrate) basarisiz oldu." }

    if ($CheckOnly) {
        Write-Host "HAZIR: Tum kontroller basarili." -ForegroundColor Green
        exit 0
    }

    $port = Get-FreePort 8000
    $url = "http://127.0.0.1:$port"

    Write-Host ""
    Write-Host "Uygulama baslatiliyor: $url" -ForegroundColor Green
    Write-Host "Tarayici otomatik acilacaktir." -ForegroundColor Yellow
    Write-Host "Kapatmak icin bu pencereyi kapatabilir veya Ctrl+C tuslarina basabilirsiniz." -ForegroundColor Yellow
    Write-Host ""

    Start-Process -FilePath "powershell.exe" -WindowStyle Hidden -ArgumentList @(
        "-NoProfile",
        "-Command",
        "Start-Sleep -Seconds 2; Start-Process '$url'"
    ) | Out-Null

    & $phpExe artisan serve --host=127.0.0.1 --port=$port
} catch {
    Write-Host ""
    Write-Host "HATA OLUSTU: $($_.Exception.Message)" -ForegroundColor Red
    if ($CheckOnly) { exit 1 }
    Read-Host "Cikmak icin Enter tusuna basin"
    exit 1
}
