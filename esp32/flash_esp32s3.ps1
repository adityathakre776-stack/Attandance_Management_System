# ============================================================
#  flash_esp32s3.ps1
#  Automatically finds and flashes ESP32-S3 firmware
#  Run AFTER: Arduino IDE → Sketch → Export Compiled Binary
#
#  Usage: Right-click → Run with PowerShell
#         (Hold BOOT+RST on ESP32-S3 before running)
# ============================================================

$ESPTOOL   = "C:\Users\ROg\AppData\Local\Arduino15\packages\esp32\tools\esptool_py\5.2.0\esptool.exe"
$SKETCH_DIR = "C:\xampp\htdocs\AAttendance\esp32\attendance_display"
$BAUD      = 921600
$CHIP      = "esp32s3"

Write-Host ""
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  ESP32-S3 Auto Flash Tool" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# ── Find the compiled .bin files ──────────────────────────
Write-Host "[1/4] Searching for compiled binaries..." -ForegroundColor Yellow

$binFiles = Get-ChildItem -Path $SKETCH_DIR -Recurse -Filter "*.bin" |
            Where-Object { $_.Length -gt 100000 } |
            Sort-Object LastWriteTime -Descending

if (-not $binFiles) {
    Write-Host "ERROR: No .bin file found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please do this first in Arduino IDE:" -ForegroundColor Yellow
    Write-Host "  Sketch -> Export Compiled Binary" -ForegroundColor White
    Write-Host ""
    Write-Host "Then run this script again." -ForegroundColor Yellow
    pause
    exit 1
}

$mainBin = $binFiles | Select-Object -First 1
Write-Host "Found: $($mainBin.Name)  ($([math]::Round($mainBin.Length/1KB))KB)" -ForegroundColor Green

# Find bootloader
$bootBin = Get-ChildItem -Path $SKETCH_DIR -Recurse -Filter "*bootloader*.bin" |
           Sort-Object LastWriteTime -Descending | Select-Object -First 1

# Find partition table
$partBin = Get-ChildItem -Path $SKETCH_DIR -Recurse -Filter "*partition*.bin" |
           Sort-Object LastWriteTime -Descending | Select-Object -First 1

# ── Find ESP32-S3 COM port ─────────────────────────────────
Write-Host ""
Write-Host "[2/4] Detecting ESP32-S3 COM port..." -ForegroundColor Yellow

$espPort = $null
for ($i = 0; $i -lt 20; $i++) {
    $devices = Get-PnpDevice | Where-Object { $_.DeviceID -match "VID_303A" -and $_.Status -eq "OK" }
    $portDev = Get-PnpDevice -Class Ports | Where-Object {
        $_.Status -eq "OK" -and $_.Name -notmatch "Bluetooth"
    }
    if ($portDev) {
        $espPort = ($portDev.Name -replace '.*\((\w+)\).*','$1') | Select-Object -First 1
        break
    }
    Write-Host "  Waiting for port... (hold BOOT+RST on ESP32-S3)" -ForegroundColor Gray
    Start-Sleep -Milliseconds 500
}

if (-not $espPort) {
    Write-Host ""
    Write-Host "No ESP32-S3 port found. Trying all non-Bluetooth COM ports..." -ForegroundColor Yellow
    $allPorts = [System.IO.Ports.SerialPort]::GetPortNames() | Where-Object { $_ -notmatch "^COM(9|10|11|19|20|21|22|23|24|25)$" }
    if ($allPorts) {
        $espPort = $allPorts | Select-Object -First 1
        Write-Host "Trying port: $espPort" -ForegroundColor Yellow
    } else {
        Write-Host "ERROR: No suitable COM port found!" -ForegroundColor Red
        Write-Host "Hold BOOT+RST on ESP32-S3, then run this script again." -ForegroundColor Yellow
        pause
        exit 1
    }
}

Write-Host "Using port: $espPort" -ForegroundColor Green

# ── Flash ──────────────────────────────────────────────────
Write-Host ""
Write-Host "[3/4] Flashing ESP32-S3..." -ForegroundColor Yellow
Write-Host "Hold BOOT button NOW if not already in download mode!" -ForegroundColor Red
Write-Host ""

$flashArgs = @(
    "--chip", $CHIP,
    "--port", $espPort,
    "--baud", $BAUD,
    "--before", "default_reset",
    "--after",  "hard_reset",
    "write_flash",
    "--flash_mode", "dio",
    "--flash_freq", "80m",
    "--flash_size", "4MB"
)

# Add bootloader if found
if ($bootBin) {
    $flashArgs += "0x0", $bootBin.FullName
    Write-Host "Bootloader: $($bootBin.Name)" -ForegroundColor Gray
}

# Add partition table if found
if ($partBin) {
    $flashArgs += "0x8000", $partBin.FullName
    Write-Host "Partitions: $($partBin.Name)" -ForegroundColor Gray
}

# Add boot_app0 from Arduino package
$bootApp0 = Get-ChildItem -Path "$env:LOCALAPPDATA\Arduino15\packages\esp32" -Recurse -Filter "boot_app0.bin" -ErrorAction SilentlyContinue | Select-Object -First 1
if ($bootApp0) {
    $flashArgs += "0xe000", $bootApp0.FullName
    Write-Host "boot_app0: found" -ForegroundColor Gray
}

# Main firmware
$flashArgs += "0x10000", $mainBin.FullName
Write-Host "Firmware:  $($mainBin.Name)" -ForegroundColor Gray
Write-Host ""

& $ESPTOOL @flashArgs

# ── Result ─────────────────────────────────────────────────
Write-Host ""
if ($LASTEXITCODE -eq 0) {
    Write-Host "============================================" -ForegroundColor Green
    Write-Host "  FLASH SUCCESSFUL! Board is rebooting..." -ForegroundColor Green
    Write-Host "============================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Open Serial Monitor at 115200 baud to see output." -ForegroundColor Cyan
} else {
    Write-Host "============================================" -ForegroundColor Red
    Write-Host "  FLASH FAILED. Try these:" -ForegroundColor Red
    Write-Host "  1. Hold BOOT+RST, then run script again" -ForegroundColor Yellow
    Write-Host "  2. Check USB cable (use data cable)" -ForegroundColor Yellow
    Write-Host "  3. Try a different USB port on PC" -ForegroundColor Yellow
    Write-Host "============================================" -ForegroundColor Red
}

pause
