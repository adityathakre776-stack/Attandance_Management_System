// ============================================================
//  config.h — ESP32 RFID Attendance Display
//  Board: ESP32 DevKit V1 (WROOM-32 / 38-pin)
//  Edit WiFi credentials and SERVER_IP before flashing!
// ============================================================

#ifndef CONFIG_H
#define CONFIG_H

// ── WiFi Credentials ──────────────────────────────────────
#define WIFI_SSID       "LAPTOP-5LJI46P9 1083"  // ← Your WiFi SSID
#define WIFI_PASSWORD   "12345678"              // ← Your WiFi Password

// ── XAMPP Server ──────────────────────────────────────────
// Run `ipconfig` on your PC → find IPv4 under your WiFi adapter
// Example: 192.168.1.5  (NOT 127.0.0.1 — ESP32 cannot reach localhost)
#define SERVER_IP       "192.168.137.1"        // ← Windows Hotspot gateway (your laptop)
#define SERVER_PORT     80
#define API_PATH        "/AAttendance/api/get_last_student.php"

// ── Poll Interval ─────────────────────────────────────────
#define POLL_INTERVAL_MS   2000   // Poll server every 2 seconds
#define WIFI_TIMEOUT_MS   10000   // WiFi connect timeout (10s)
#define WIFI_RETRY_DELAY   5000   // Retry delay after fail

// ── Photo / Thumbnail ─────────────────────────────────────
// Thumbnail size (pixels) — must match get_thumbnail.php?size=
// TFT photo area is 82×89 px; server resizes to PHOTO_THUMB_SIZE square
#define PHOTO_THUMB_SIZE   80    // px — keep ≤82 to fit photo area

// ── ST7735 TFT SPI Pins (ESP32 DevKit V1 — VSPI) ─────────
//  ESP32 VSPI default hardware SPI bus:
//    SCK  → GPIO 18   (connect TFT CLK/SCK here)
//    MOSI → GPIO 23   (connect TFT SDA/MOSI here)
//    MISO → GPIO 19   (not needed for TFT, used by RFID)
//
//  Control pins (any GPIO, chosen for clean layout):
#define TFT_CS      5    // Chip Select   → GPIO 5
#define TFT_DC      2    // Data/Command  → GPIO 2
#define TFT_RST     4    // Reset         → GPIO 4
// SCK  = GPIO 18 (VSPI hardware — no define needed for TFT_eSPI default)
// MOSI = GPIO 23 (VSPI hardware — no define needed for TFT_eSPI default)

// ── RC522 RFID SPI Pins (ESP32 DevKit V1) ────────────────
//  Shares VSPI bus with TFT (different CS pin)
//  Phase 2 — connect when adding RFID
#define RFID_SS      15   // RC522 SDA/SS  → GPIO 15
#define RFID_RST     17   // RC522 RST     → GPIO 17
// RFID SCK  = GPIO 18 (shared VSPI bus)
// RFID MOSI = GPIO 23 (shared VSPI bus)
// RFID MISO = GPIO 19 (shared VSPI bus)

// ── Buzzer & LED ──────────────────────────────────────────
#define BUZZER_PIN  26   // Active buzzer signal → GPIO 26
#define LED_PIN     27   // Status LED (through 330Ω resistor) → GPIO 27

// ── Buzzer Settings ───────────────────────────────────────
#define BEEP_SUCCESS_FREQ  1000   // Hz — success beep
#define BEEP_SUCCESS_DUR    150   // ms
#define BEEP_ERROR_FREQ     400   // Hz — error/no-data beep
#define BEEP_ERROR_DUR      500   // ms

// ── TFT Colors (RGB565) ──────────────────────────────────
#define COLOR_BG      0x0821   // Dark navy background
#define COLOR_CYAN    0x07FF   // Neon cyan
#define COLOR_GREEN   0x07E0   // Neon green
#define COLOR_RED     0xF800   // Red
#define COLOR_ORANGE  0xFD20   // Orange
#define COLOR_YELLOW  0xFFE0   // Yellow
#define COLOR_WHITE   0xFFFF   // White
#define COLOR_GRAY    0x4A49   // Dark gray

#endif // CONFIG_H
