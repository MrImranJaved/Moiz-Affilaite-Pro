# Moiz Affiliate Pro Release Script
# This script prepares the plugin for production by building assets and zipping the core files.

$pluginSlug = "moiz-affiliate-pro"
$distDir = "release"
$releaseDir = "$distDir\$pluginSlug"
$zipFile = "$distDir\$pluginSlug.zip"

Write-Host "--- Starting Release Process ---" -ForegroundColor Yellow

# Add common paths to environment if they are missing
$pathsToAdd = @(
    "C:\Users\Hp\AppData\Local\Programs\Local\resources\extraResources\lightning-services\php-8.2.27+1\bin\win64",
    "C:\composer",
    "C:\laragon\bin\composer"
)

foreach ($path in $pathsToAdd) {
    if (Test-Path $path) {
        $env:PATH = "$path;" + $env:PATH
    }
}

# 1. Clean up old release directory
if (Test-Path $distDir) {
    Write-Host "Cleaning up old release files..." -ForegroundColor Gray
    Remove-Item -Recurse -Force $distDir
}
New-Item -ItemType Directory -Path $releaseDir | Out-Null

# 2. Build Assets (JS/CSS)
Write-Host "Building production assets (npm run build)..." -ForegroundColor Cyan
npm run build

if ($LASTEXITCODE -ne 0) {
    Write-Host "Error: npm build failed!" -ForegroundColor Red
    exit $LASTEXITCODE
}

# 3. Install Production PHP Dependencies
Write-Host "Installing production PHP dependencies (composer install --no-dev)..." -ForegroundColor Cyan

# Try to find composer
$composerCmd = "composer"
if (!(Get-Command $composerCmd -ErrorAction SilentlyContinue)) {
    if (Test-Path "C:\composer\composer.bat") {
        $composerCmd = "C:\composer\composer.bat"
    } elseif (Test-Path "C:\laragon\bin\composer\composer.bat") {
        $composerCmd = "C:\laragon\bin\composer\composer.bat"
    }
}

& $composerCmd install --no-dev --optimize-autoloader --quiet

if ($LASTEXITCODE -ne 0) {
    Write-Host "Error: Composer installation failed!" -ForegroundColor Red
    exit $LASTEXITCODE
}

# 4. Define files and folders to include
$includeList = @(
    "moiz-affiliate-pro.php",
    "includes",
    "vendor",
    "build",
    "README.txt",
    "readme.txt",
    "LICENSE",
    "license.txt",
    "languages",
    "assets"
)

Write-Host "Copying files to release directory..." -ForegroundColor Cyan
foreach ($item in $includeList) {
    if (Test-Path $item) {
        $dest = Join-Path $releaseDir $item
        # Create parent directory if it's a file in a subfolder (though here they are mostly root)
        Copy-Item -Path $item -Destination $releaseDir -Recurse -Force
    }
}

# 5. Create the Zip File
Write-Host "Creating zip archive..." -ForegroundColor Cyan
# We zip the folder itself so it extracts into a folder
Compress-Archive -Path $releaseDir -DestinationPath $zipFile -Force

# 6. Reinstall Dev Dependencies (Optional but good for developer experience)
Write-Host "Restoring dev dependencies..." -ForegroundColor Gray
& $composerCmd install --quiet

# 7. Final Summary
$zipSize = (Get-Item $zipFile).Length / 1KB
Write-Host "--- Release Complete ---" -ForegroundColor Green
Write-Host "Zip File: $zipFile"
Write-Host "Size: $([Math]::Round($zipSize, 2)) KB"
Write-Host "You can now distribute the zip file located in the 'release' folder."
