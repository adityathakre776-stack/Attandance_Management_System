<?php
// ============================================================
//  api/get_thumbnail.php
//  GET /api/get_thumbnail.php?photo=student1.jpg&size=80
//
//  Returns a square JPEG thumbnail of the student photo,
//  resized to ?size px (default 80).
//  Called by ESP32 to download a TFT-friendly small image.
//
//  Requirements: PHP GD extension (enabled in XAMPP by default)
// ============================================================

require_once __DIR__ . '/../config.php';

// ── Parameters ────────────────────────────────────────────
$photoFile = isset($_GET['photo']) ? basename($_GET['photo']) : 'default.png';
$size      = isset($_GET['size'])  ? max(20, min(160, (int)$_GET['size'])) : 80;

$sourcePath = PHOTOS_DIR . $photoFile;

// ── Serve default if file missing ─────────────────────────
if (!file_exists($sourcePath)) {
    $sourcePath = PHOTOS_DIR . 'default.png';
}

// ── Fallback: serve a plain-color block if no file at all ─
if (!file_exists($sourcePath)) {
    // Generate a grey placeholder JPEG in memory
    $img = imagecreatetruecolor($size, $size);
    $bg  = imagecolorallocate($img, 40, 44, 52);
    $fg  = imagecolorallocate($img, 100, 120, 140);
    imagefill($img, 0, 0, $bg);
    imagestring($img, 2, 8, $size / 2 - 8, 'No Photo', $fg);
    header('Content-Type: image/jpeg');
    header('Cache-Control: max-age=300');
    imagejpeg($img, null, 75);
    imagedestroy($img);
    exit;
}

// ── Load source image (supports jpg, png, gif, webp) ─────
$ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

switch ($ext) {
    case 'jpg':
    case 'jpeg':
        $src = @imagecreatefromjpeg($sourcePath);
        break;
    case 'png':
        $src = @imagecreatefrompng($sourcePath);
        break;
    case 'gif':
        $src = @imagecreatefromgif($sourcePath);
        break;
    case 'webp':
        $src = function_exists('imagecreatefromwebp')
             ? @imagecreatefromwebp($sourcePath)
             : false;
        break;
    default:
        $src = false;
}

if (!$src) {
    http_response_code(415);
    die('Unsupported image format');
}

// ── Get source dimensions ────────────────────────────────
$srcW = imagesx($src);
$srcH = imagesy($src);

// ── Calculate square crop (centre crop) ──────────────────
if ($srcW > $srcH) {
    $cropX = (int)(($srcW - $srcH) / 2);
    $cropY = 0;
    $cropS = $srcH;
} elseif ($srcH > $srcW) {
    $cropX = 0;
    $cropY = (int)(($srcH - $srcW) / 2);
    $cropS = $srcW;
} else {
    $cropX = $cropY = 0;
    $cropS = $srcW;
}

// ── Create output thumbnail ──────────────────────────────
$thumb = imagecreatetruecolor($size, $size);

// Preserve transparency for PNG
imagecolorallocate($thumb, 0, 0, 0);
imagecopyresampled(
    $thumb, $src,
    0, 0,           // dest x, y
    $cropX, $cropY, // src x, y
    $size, $size,   // dest w, h
    $cropS, $cropS  // src w, h
);

imagedestroy($src);

// ── Output JPEG ───────────────────────────────────────────
// Quality 80 = good balance of size vs clarity for TFT display
header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=600');  // cache 10 min
header('X-Photo-Size: ' . $size . 'x' . $size);

imagejpeg($thumb, null, 80);
imagedestroy($thumb);
