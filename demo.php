<?php
// ============================================================
//  demo.php — Attendance Demo Page
//  Click a student card to mark attendance & update display
// ============================================================
require_once __DIR__ . '/config.php';

$db = getDB();
$today = date('Y-m-d');

// Fetch students with today's attendance status
$result = $db->query(
    "SELECT s.id, s.name, s.roll_no, s.branch, s.photo,
            COALESCE(a.status, NULL) AS status, a.time AS att_time
     FROM students s
     LEFT JOIN attendance a ON a.student_id = s.id AND a.date = '$today'
     ORDER BY s.id ASC"
);
$students = [];
while ($row = $result->fetch_assoc()) {
    $row['photo_url'] = PHOTOS_URL . ($row['photo'] ?: 'default.png');
    $students[] = $row;
}

$activePage = 'demo';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Demo Mode — RFID Attendance System</title>
  <meta name="description" content="Demo attendance marking — simulate RFID card scans by clicking student cards.">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .demo-scan-instruction {
      text-align: center;
      margin-bottom: 2rem;
    }
    .demo-scan-instruction p {
      font-size: 0.95rem;
      color: var(--text-secondary);
      margin-top: 0.5rem;
    }
    .rfid-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 64px; height: 64px;
      background: var(--cyan-dim);
      border: 2px solid var(--cyan);
      border-radius: 50%;
      font-size: 1.8rem;
      margin: 0 auto 1rem;
      box-shadow: 0 0 30px var(--cyan-glow);
      animation: scanPulse 2s ease-in-out infinite;
    }
    .demo-link-row {
      display: flex; justify-content: center; gap: 1rem;
      flex-wrap: wrap; margin-top: 2.5rem;
    }
  </style>
</head>
<body>
<div class="bg-grid"></div>
<?php require_once __DIR__ . '/includes/nav.php'; ?>

<div class="page-wrapper">
<div class="container">

  <!-- Header -->
  <div class="page-header">
    <div class="header-row">
      <div>
        <h1>🎮 Demo Mode</h1>
        <p>Simulate RFID card scans — click any student card to mark attendance</p>
      </div>
      <a href="display.php" target="_blank" class="btn btn-primary">
        📺 Open Display →
      </a>
    </div>
  </div>

  <!-- Instruction card -->
  <div class="glass-card demo-scan-instruction">
    <div class="rfid-icon">📡</div>
    <h2 style="font-family:'Orbitron',monospace;font-size:1rem;color:var(--cyan);letter-spacing:.06em">TAP TO SCAN</h2>
    <p>Click a student card below to simulate an RFID scan.<br>
       The <a href="display.php" target="_blank">Display Page</a> will update automatically within 1 second.</p>
  </div>

  <!-- Student Cards Grid -->
  <div class="demo-grid">
    <?php foreach ($students as $s): ?>
    <div class="demo-card"
         id="card-<?= $s['id'] ?>"
         data-student-id="<?= $s['id'] ?>"
         role="button"
         aria-label="Mark attendance for <?= htmlspecialchars($s['name']) ?>">

      <img src="<?= htmlspecialchars($s['photo_url']) ?>"
           alt="<?= htmlspecialchars($s['name']) ?>"
           class="demo-photo"
           onerror="this.src='photos/default.png'">

      <div class="demo-name"><?= htmlspecialchars($s['name']) ?></div>
      <div class="demo-roll"><?= htmlspecialchars($s['roll_no']) ?></div>
      <div class="demo-branch"><?= htmlspecialchars($s['branch']) ?></div>

      <span class="demo-status-badge <?= $s['status'] ? strtolower($s['status']) : '' ?>">
        <?= $s['status'] ?: 'Not Marked' ?>
      </span>
      <?php if ($s['att_time']): ?>
      <div style="font-size:.72rem;color:var(--text-muted);margin-bottom:.75rem">
        at <?= substr($s['att_time'], 0, 8) ?>
      </div>
      <?php endif; ?>

      <button class="btn btn-primary demo-btn" id="btn-<?= $s['id'] ?>" style="width:100%">
        📡 Scan Student <?= $s['id'] ?>
      </button>
    </div>
    <?php endforeach; ?>

    <?php if (empty($students)): ?>
    <div class="glass-card" style="grid-column:1/-1;text-align:center;padding:3rem">
      <div class="idle-icon">👥</div>
      <p style="color:var(--text-secondary)">No students found. <a href="admin/students.php">Add students →</a></p>
    </div>
    <?php endif; ?>
  </div>

  <!-- Links row -->
  <div class="demo-link-row">
    <a href="dashboard.php" class="btn btn-ghost">📊 View Dashboard</a>
    <a href="admin/attendance.php" class="btn btn-ghost">📋 Attendance Log</a>
    <a href="display.php" target="_blank" class="btn btn-ghost">📺 Display Page</a>
  </div>

</div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
