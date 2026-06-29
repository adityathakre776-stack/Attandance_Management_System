<?php
// ── Shared navigation partial ─────────────────────────────
// Usage: $activePage = 'dashboard'; require 'includes/nav.php';
$activePage = $activePage ?? '';
$navItems = [
  'dashboard' => ['href' => '/AAttendance/dashboard.php',      'icon' => '📊', 'label' => 'Dashboard'],
  'demo'      => ['href' => '/AAttendance/demo.php',           'icon' => '🎮', 'label' => 'Demo'],
  'display'   => ['href' => '/AAttendance/display.php',        'icon' => '📺', 'label' => 'Display', 'badge' => 'LIVE'],
  'students'  => ['href' => '/AAttendance/admin/students.php', 'icon' => '👥', 'label' => 'Students'],
  'attendance'=> ['href' => '/AAttendance/admin/attendance.php','icon' => '📋', 'label' => 'Attendance'],
];
?>
<nav class="nav">
  <a href="/AAttendance/" class="nav-brand">
    <div class="brand-icon">📡</div>
    <span>RFID<em>Track</em></span>
  </a>
  <ul class="nav-links">
    <?php foreach ($navItems as $key => $item): ?>
    <li>
      <a href="<?= $item['href'] ?>"
         class="<?= $activePage === $key ? 'active' : '' ?>">
        <?= $item['icon'] ?>
        <span class="nav-text"><?= $item['label'] ?></span>
        <?php if (!empty($item['badge'])): ?>
          <span class="nav-badge"><?= $item['badge'] ?></span>
        <?php endif; ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</nav>
