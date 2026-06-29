// ================================================================
//  User_Setup.h for TFT_eSPI
//  Board : ESP32 DevKit V1 (WROOM-32)
//  Display: 1.8" ST7735  128x160  SPI
//
//  HOW TO INSTALL:
//  1. Find this file at:
//     C:\Users\<YourName>\Documents\Arduino\libraries\TFT_eSPI\User_Setup.h
//  2. REPLACE the entire contents of that file with this file
//  3. Save and re-compile the sketch in Arduino IDE
//
//  IF DISPLAY STILL WHITE:
//  Try changing the TAB TYPE below (one at a time):
//    Step 1: Try #define ST7735_BLACKTAB     (most common for red PCB)
//    Step 2: Try #define ST7735_GREENTAB     (blue/green PCB)
//    Step 3: Try #define ST7735_GREENTAB2    (some Chinese modules)
//    Step 4: Try #define ST7735_GREENTAB3    (rare)
// ================================================================

// ── DRIVER SELECTION (DO NOT change this) ────────────────────
#define ST7735_DRIVER       // 1.8" ST7735 display

// ── DISPLAY SIZE ────────────────────────────────────────────
#define TFT_WIDTH  128
#define TFT_HEIGHT 160

// ── TAB TYPE — CHANGE THIS IF SCREEN IS WHITE ───────────────
// Uncomment EXACTLY ONE of these. Start with BLACKTAB.
#define ST7735_BLACKTAB      // ← TRY THIS FIRST (most 1.8" red-PCB modules)
//#define ST7735_GREENTAB    // ← TRY IF BLACKTAB SHOWS WHITE
//#define ST7735_GREENTAB2   // ← TRY NEXT
//#define ST7735_GREENTAB3   // ← TRY LAST

// ── SPI PINS (ESP32 DevKit V1 — VSPI bus) ───────────────────
#define TFT_MOSI  23    // SDA  → GPIO 23
#define TFT_SCLK  18    // SCK  → GPIO 18
#define TFT_CS     5    // CS   → GPIO 5
#define TFT_DC     2    // DC   → GPIO 2
#define TFT_RST    4    // RST  → GPIO 4
// TFT_BL is NOT defined — connect TFT LED/BL pin to 3.3V directly

// ── FONTS TO LOAD ────────────────────────────────────────────
#define LOAD_GLCD    // Font 1. Original Adafruit 8 pixel font
#define LOAD_FONT2   // Font 2. Small 16 pixel high font
#define LOAD_FONT4   // Font 4. Medium 26 pixel high font
#define LOAD_FONT6   // Font 6. Large 48 pixel high font
#define LOAD_FONT7   // Font 7. 7 segment 48 pixel high font
#define LOAD_FONT8   // Font 8. Large 75 pixel high font
#define LOAD_GFXFF   // FreeFonts — include access to the 48 Adafruit_GFX free fonts

#define SMOOTH_FONT  // Smooth (anti-aliased) fonts

// ── SPI SPEED ────────────────────────────────────────────────
// Start with 27MHz. If you get display glitches, try 20000000
#define SPI_FREQUENCY       27000000
#define SPI_READ_FREQUENCY   5000000
#define SPI_TOUCH_FREQUENCY  2500000
