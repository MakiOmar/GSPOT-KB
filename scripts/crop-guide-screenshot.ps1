param(
    [Parameter(Mandatory = $true)][string]$Name,
    [double]$X = 0,
    [double]$Y = 0,
    [double]$W = 1280,
    [double]$H = 800,
    [double]$Scale = 1.25,
    [string]$SourceDir = (Join-Path $env:APPDATA 'Cursor\browser-screenshots')
)

# Crops a browser screenshot (X, Y, W, H in CSS pixels from the top-left) into public/img/guide/<Name>.png.
# See docs/GUIDE_MAINTENANCE.md.
Add-Type -AssemblyName System.Drawing

$src = Join-Path $SourceDir "$Name.png"
$dstDir = Join-Path $PSScriptRoot '..\public\img\guide'
New-Item -ItemType Directory -Force -Path $dstDir | Out-Null
$dst = Join-Path (Resolve-Path $dstDir) "$Name.png"

$img = [System.Drawing.Bitmap]::FromFile($src)
try {
    $rect = New-Object System.Drawing.Rectangle ([int]($X * $Scale)), ([int]($Y * $Scale)), ([int]($W * $Scale)), ([int]($H * $Scale))
    $out = $img.Clone($rect, $img.PixelFormat)
    try {
        $out.Save($dst, [System.Drawing.Imaging.ImageFormat]::Png)
        "$Name -> $($out.Width)x$($out.Height)"
    } finally { $out.Dispose() }
} finally { $img.Dispose() }
