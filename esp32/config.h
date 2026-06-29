// ============================================================
//  esp32/config.h — Reference copy (same as attendance_display/config.h)
//  Board: ESP32 DevKit V1 (WROOM-32, 38-pin)
// ============================================================

#ifndef CONFIG_H
#define CONFIG_H

// ── WiFi Credentials ──────────────────────────────────────
#define WIFI_SSID       "YOUR_WIFI_SSID"       // ← Change this
#define WIFI_PASSWORD   "YOUR_WIFI_PASSWORD"   // ← Change this

// ── XAMPP Server ──────────────────────────────────────────
// Run `ipconfig` on your PC → find IPv4 Address of your WiFi adapter
// Example: 192.168.1.5  (NOT 127.0.0.1 — that is localhost only)
#define SERVER_IP       "192.168.1.100"        // ← Change this
#define SERVER_PORT     80
#define API_PATH        "/AAttendance/api/get_last_student.php"

// ── Poll Interval ─────────────────────────────────────────
#define POLL_INTERVAL_MS  2000   // Poll server every 2 seconds
#define WIFI_TIMEOUT_MS  10000   // 10 seconds connection timeout
#define WIFI_RETRY_DELAY  5000   // Retry after 5 seconds

// ── ST7735 TFT Pins (ESP32 DevKit V1 — VSPI hardware SPI) ─
//
//  VSPI Bus (hardware SPI on ESP32 DevKit V1):
//    SCK  → GPIO 18   ← Connect TFT CLK here
//    MOSI → GPIO 23   ← Connect TFT SDA/DIN here
//    MISO → GPIO 19   ← Connect RC522 MISO here (TFT does not use MISO)
//
//  TFT Control Pins:
#define TFT_CS   5   // Chip Select   → GPIO 5
#define TFT_DC   2   // Data/Command  → GPIO 2
#define TFT_RST  4   // Reset         → GPIO 4

// ── RC522 RFID Pins (Phase 2 — future) ───────────────────
//  Shares VSPI bus with TFT
#define RFID_SS   15   // RC522 SDA/SS  → GPIO 15
#define RFID_RST  17   // RC522 RST     → GPIO 17

// ── Buzzer & LED ──────────────────────────────────────────
#define BUZZER_PIN  26   // Active buzzer  → GPIO 26
#define LED_PIN     27   // Status LED     → GPIO 27 (through 330Ω)

// ── Buzzer Tones ─────────────────────────────────────────
#define BEEP_SUCCESS_FREQ  1000   // Hz
#define BEEP_SUCCESS_DUR    150   // ms
#define BEEP_ERROR_FREQ     400   // Hz
#define BEEP_ERROR_DUR      500   // ms

// ── TFT Colors (RGB565) ──────────────────────────────────
#define COLOR_BG      0x0821   // Dark navy
#define COLOR_CYAN    0x07FF   // Neon cyan
#define COLOR_GREEN   0x07E0   // Neon green
#define COLOR_RED     0xF800   // Red
#define COLOR_ORANGE  0xFD20   // Orange
#define COLOR_WHITE   0xFFFF
#define COLOR_GRAY    0x4A49   // Dark gray
#define COLOR_YELLOW  0xFFE0

#endif // CONFIG_H
