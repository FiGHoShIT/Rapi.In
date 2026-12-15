param(
    [ValidateSet("debug", "release")]
    [string]$BuildType = "debug",
    [string]$ServerUrl = ""
)

$ErrorActionPreference = "Stop"

$mobileDir = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path
$androidDir = Join-Path $mobileDir "android"

# Pastikan JAVA_HOME mengarah ke JDK 17+ (bukan JRE 1.8)
if (-not $env:JAVA_HOME -or -not (Test-Path (Join-Path $env:JAVA_HOME "bin\javac.exe"))) {
    $adoptium = Get-ChildItem "$env:LOCALAPPDATA\Programs\Eclipse Adoptium" -Directory -ErrorAction SilentlyContinue |
        Sort-Object Name -Descending | Select-Object -First 1
    if ($adoptium) {
        $env:JAVA_HOME = $adoptium.FullName
    }
}
if ($env:JAVA_HOME -and (Test-Path (Join-Path $env:JAVA_HOME "bin"))) {
    $env:PATH = (Join-Path $env:JAVA_HOME "bin") + ";" + $env:PATH
}

# Pastikan ANDROID_HOME mengarah ke Android SDK lokal
if (-not $env:ANDROID_HOME) {
    $defaultSdk = Join-Path $env:LOCALAPPDATA "Android\Sdk"
    if (Test-Path $defaultSdk) {
        $env:ANDROID_HOME = $defaultSdk
        $env:ANDROID_SDK_ROOT = $defaultSdk
    }
}

if (-not $env:ANDROID_HOME -or -not (Test-Path $env:ANDROID_HOME)) {
    throw "Android SDK tidak ditemukan. Pastikan ANDROID_HOME mengarah ke folder Android\Sdk."
}

# Tulis local.properties agar Gradle selalu menemukan SDK
$sdkEscaped = $env:ANDROID_HOME -replace '\\', '\\' -replace ':', '\:'
Set-Content -Path (Join-Path $androidDir "local.properties") -Value "sdk.dir=$sdkEscaped" -Encoding ASCII

if ($ServerUrl -ne "") {
    $env:RAPIIN_SERVER_URL = $ServerUrl
    Write-Host "Menggunakan RAPIIN_SERVER_URL=$ServerUrl" -ForegroundColor Cyan
}

Push-Location $mobileDir
try {
    Write-Host "[1/2] Sinkronisasi aset & konfigurasi Capacitor ke Android..." -ForegroundColor Cyan
    & (Join-Path $mobileDir "node_modules\.bin\cap.cmd") sync android
    if ($LASTEXITCODE -ne 0) {
        throw "cap sync android gagal (exit code $LASTEXITCODE)."
    }

    $gradleTask = if ($BuildType -eq "release") { "assembleRelease" } else { "assembleDebug" }
    Write-Host "[2/2] Mengompilasi APK ($gradleTask) dengan Gradle..." -ForegroundColor Cyan

    Push-Location $androidDir
    try {
        & .\gradlew.bat $gradleTask
        if ($LASTEXITCODE -ne 0) {
            throw "Gradle $gradleTask gagal (exit code $LASTEXITCODE)."
        }
    } finally {
        Pop-Location
    }

    $apkDir = Join-Path $androidDir "app\build\outputs\apk\$BuildType"
    $apkFile = Get-ChildItem -Path $apkDir -Filter "*.apk" -ErrorAction SilentlyContinue | Select-Object -First 1
    if (-not $apkFile) {
        throw "File APK tidak ditemukan di $apkDir"
    }

    $sizeMb = [Math]::Round($apkFile.Length / 1MB, 2)
    Write-Host ""
    Write-Host "Build APK berhasil!" -ForegroundColor Green
    Write-Host "Lokasi APK : $($apkFile.FullName)" -ForegroundColor Green
    Write-Host "Ukuran     : $sizeMb MB" -ForegroundColor Green
} finally {
    Pop-Location
}
