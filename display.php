<?php
// ============================================================
//  display.php — Full-screen Kiosk Display
//  Polls get_last_student.php every 1 second via AJAX
//  Designed to run on a TV / classroom monitor
// ============================================================
require_once __DIR__ . '/config.php';
$activePage = 'display';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live Display — RFID Attendance System</title>
  <meta name="description" content="Live attendance display showing last scanned student — updates automatically.">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      overflow: hidden;
      background: var(--bg-base);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .display-layout {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 2rem;
      gap: 2rem;
    }
    .display-header {
      text-align: center;
    }
    .display-header h1 {
      font-family: 'Orbitron', monospace;
      font-size: clamp(1rem, 2.5vw, 1.4rem);
      color: var(--text-muted);
      letter-spacing: 0.2em;
      text-transform: uppercase;
      font-weight: 400;
      margin-bottom: 0.5rem;
    }
    .system-label {
      font-family: 'Orbitron', monospace;
      font-size: clamp(1.5rem, 4vw, 2.5rem);
      font-weight: 900;
      background: var(--grad-primary);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: 0.05em;
    }

    /* Scan card override for display page */
    .scan-card { transition: opacity 0.3s ease, border-color 0.5s ease; }
    .scan-card.hidden, .idle-state.hidden { display: none; }

    .display-bottom {
      display: flex; align-items: center; gap: 2rem;
      flex-wrap: wrap; justify-content: center;
    }

    /* Scan line animation */
    .scan-line {
      position: fixed; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--cyan), transparent);
      opacity: 0.4;
      animation: scanLine 4s linear infinite;
    }
    @keyframes scanLine {
      0%   { top: 0; }
      100% { top: 100%; }
    }

    /* Corner decorations */
    .corner {
      position: fixed;
      width: 40px; height: 40px;
      border-color: var(--cyan);
      border-style: solid;
      opacity: 0.3;
    }
    .corner-tl { top: 20px; left: 20px; border-width: 2px 0 0 2px; }
    .corner-tr { top: 20px; right: 20px; border-width: 2px 2px 0 0; }
    .corner-bl { bottom: 20px; left: 20px; border-width: 0 0 2px 2px; }
    .corner-br { bottom: 20px; right: 20px; border-width: 0 2px 2px 0; }

    /* Status bar */
    .status-bar {
      position: fixed; bottom: 0; left: 0; right: 0;
      height: 44px;
      background: rgba(5, 11, 24, 0.9);
      border-top: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 2rem;
      font-size: 0.78rem;
      color: var(--text-muted);
    }
    .status-bar .live-dot { font-size: 0.72rem; }
  </style>
</head>
<body>
<div class="bg-grid"></div>
<div class="scan-line"></div>
<!-- Corner decorations -->
<div class="corner corner-tl"></div>
<div class="corner corner-tr"></div>
<div class="corner corner-bl"></div>
<div class="corner corner-br"></div>

<div class="display-layout">

  <!-- Header -->
  <div class="display-header">
    <div class="system-label">📡 RFID ATTENDANCE SYSTEM</div>
    <h1>Smart Attendance Tracking</h1>
    <div class="live-clock" id="live-clock"></div>
    <div class="live-date" id="live-date"></div>
  </div>

  <!-- Idle State -->
  <div class="idle-state" id="idle-state">
    <div class="idle-icon">📡</div>
    <div class="idle-text">WAITING FOR SCAN...</div>
    <p style="color:var(--text-muted);font-size:.82rem;margin-top:.75rem">
      Use Demo Mode or tap an RFID card
    </p>
  </div>

  <!-- Scan Card — hidden until first scan -->
  <div class="scan-card hidden" id="scan-card">
    <div class="scan-photo-wrapper">
      <img id="scan-photo"
           src="photos/default.png"
           alt="Student Photo"
           class="scan-photo"
           onerror="this.src='photos/default.png'">
      <div class="scan-ring"></div>
      <div class="scan-ring-2"></div>
    </div>

    <div class="scan-name" id="scan-name">—</div>
    <div class="scan-roll" id="scan-roll">—</div>
    <div class="scan-branch" id="scan-branch">—</div>

    <div id="scan-status" style="margin:0.75rem 0"></div>

    <div class="scan-time-label">Last Scanned At</div>
    <div class="scan-time" id="scan-time">—</div>
  </div>

  <!-- Bottom links -->
  <div class="display-bottom">
    <a href="demo.php" class="btn btn-ghost btn-sm">🎮 Demo Mode</a>
    <a href="dashboard.php" class="btn btn-ghost btn-sm">📊 Dashboard</a>
  </div>

</div><!-- /display-layout -->

<!-- Status bar -->
<div class="status-bar">
  <span class="live-dot">Auto-refreshing every 1 second</span>
  <span>RFIDTrack v1.0 &nbsp;|&nbsp; <?= date('Y') ?></span>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
