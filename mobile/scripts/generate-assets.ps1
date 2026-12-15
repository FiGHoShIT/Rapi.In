param(
    [string]$LogoPath = (Join-Path $PSScriptRoot "..\..\public\images\logo-rapiin.png"),
    [string]$ResDir = (Join-Path $PSScriptRoot "..\android\app\src\main\res"),
    [string]$WwwImagesDir = (Join-Path $PSScriptRoot "..\www\images")
)

$ErrorActionPreference = "Stop"
Add-Type -AssemblyName System.Drawing

if (-not (Test-Path $LogoPath)) {
    throw "Logo tidak ditemukan di: $LogoPath"
}

if (-not (Test-Path $WwwImagesDir)) {
    New-Item -ItemType Directory -Force -Path $WwwImagesDir | Out-Null
}
Copy-Item -Force $LogoPath (Join-Path $WwwImagesDir "logo-rapiin.png")

$srcImg = [System.Drawing.Image]::FromFile((Resolve-Path $LogoPath).Path)

function Save-CenteredPng {
    param(
        [string]$OutPath,
        [int]$Width,
        [int]$Height,
        [double]$LogoScale,
        [System.Drawing.Color]$BgColor,
        [bool]$RoundMask = $false
    )

    $dir = Split-Path -Parent $OutPath
    if (-not (Test-Path $dir)) {
        New-Item -ItemType Directory -Force -Path $dir | Out-Null
    }

    $bmp = New-Object System.Drawing.Bitmap($Width, $Height, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
    $g.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality

    if ($RoundMask) {
        $g.Clear([System.Drawing.Color]::Transparent)
        $path = New-Object System.Drawing.Drawing2D.GraphicsPath
        $path.AddEllipse(0, 0, $Width, $Height)
        $g.SetClip($path)
        $brush = New-Object System.Drawing.SolidBrush($BgColor)
        $g.FillRectangle($brush, 0, 0, $Width, $Height)
        $brush.Dispose()
    } else {
        $g.Clear($BgColor)
    }

    $maxLogoDim = [int]([Math]::Round([Math]::Min($Width, $Height) * $LogoScale))
    $ratio = [Math]::Min($maxLogoDim / $srcImg.Width, $maxLogoDim / $srcImg.Height)
    $drawW = [int]([Math]::Round($srcImg.Width * $ratio))
    $drawH = [int]([Math]::Round($srcImg.Height * $ratio))
    $drawX = [int]([Math]::Floor(($Width - $drawW) / 2))
    $drawY = [int]([Math]::Floor(($Height - $drawH) / 2))

    $g.DrawImage($srcImg, $drawX, $drawY, $drawW, $drawH)
    $g.Dispose()

    $bmp.Save($OutPath, [System.Drawing.Imaging.ImageFormat]::Png)
    $bmp.Dispose()
}

$white = [System.Drawing.Color]::FromArgb(255, 255, 255, 255)
$transparent = [System.Drawing.Color]::Transparent
$splashBg = [System.Drawing.Color]::FromArgb(255, 255, 255, 255)

$iconSpecs = @(
    @{ Folder = "mipmap-mdpi";    Legacy = 48;  Foreground = 108 },
    @{ Folder = "mipmap-hdpi";    Legacy = 72;  Foreground = 162 },
    @{ Folder = "mipmap-xhdpi";   Legacy = 96;  Foreground = 216 },
    @{ Folder = "mipmap-xxhdpi";  Legacy = 144; Foreground = 324 },
    @{ Folder = "mipmap-xxxhdpi"; Legacy = 192; Foreground = 432 }
)

foreach ($spec in $iconSpecs) {
    $folderPath = Join-Path $ResDir $spec.Folder
    Save-CenteredPng -OutPath (Join-Path $folderPath "ic_launcher.png") -Width $spec.Legacy -Height $spec.Legacy -LogoScale 0.84 -BgColor $white -RoundMask $false
    Save-CenteredPng -OutPath (Join-Path $folderPath "ic_launcher_round.png") -Width $spec.Legacy -Height $spec.Legacy -LogoScale 0.78 -BgColor $white -RoundMask $true
    # Adaptive icon safe zone is ~66dp out of 108dp (~0.62)
    Save-CenteredPng -OutPath (Join-Path $folderPath "ic_launcher_foreground.png") -Width $spec.Foreground -Height $spec.Foreground -LogoScale 0.62 -BgColor $transparent -RoundMask $false
}

$splashSpecs = @(
    @{ Folder = "drawable";               W = 720;  H = 1280; Scale = 0.44 },
    @{ Folder = "drawable-port-mdpi";     W = 320;  H = 480;  Scale = 0.48 },
    @{ Folder = "drawable-port-hdpi";     W = 480;  H = 800;  Scale = 0.46 },
    @{ Folder = "drawable-port-xhdpi";    W = 720;  H = 1280; Scale = 0.44 },
    @{ Folder = "drawable-port-xxhdpi";   W = 960;  H = 1600; Scale = 0.42 },
    @{ Folder = "drawable-port-xxxhdpi";  W = 1280; H = 1920; Scale = 0.42 },
    @{ Folder = "drawable-land-mdpi";     W = 480;  H = 320;  Scale = 0.50 },
    @{ Folder = "drawable-land-hdpi";     W = 800;  H = 480;  Scale = 0.48 },
    @{ Folder = "drawable-land-xhdpi";    W = 1280; H = 720;  Scale = 0.46 },
    @{ Folder = "drawable-land-xxhdpi";   W = 1600; H = 960;  Scale = 0.44 },
    @{ Folder = "drawable-land-xxxhdpi";  W = 1920; H = 1280; Scale = 0.44 }
)

foreach ($sp in $splashSpecs) {
    $out = Join-Path (Join-Path $ResDir $sp.Folder) "splash.png"
    Save-CenteredPng -OutPath $out -Width $sp.W -Height $sp.H -LogoScale $sp.Scale -BgColor $splashBg -RoundMask $false
}

$srcImg.Dispose()
Write-Output "Berhasil membuat semua ikon launcher dan splash screen Rapi.In dari $LogoPath"
