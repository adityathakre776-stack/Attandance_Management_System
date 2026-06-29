<?php
// ============================================================
//  admin/attendance.php — Attendance Log & Export
// ============================================================
require_once __DIR__ . '/../config.php';
$activePage = 'attendance';
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Log — RFID Attendance Admin</title>
  <meta name="description" content="View and export attendance records filtered by date.">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="bg-grid"></div>

<nav class="nav">
  <a href="/AAttendance/" class="nav-brand">
    <div class="brand-icon">📡</div>
    <span>RFID<em>Track</em></span>
  </a>
  <ul class="nav-links">
    <li><a href="/AAttendance/dashboard.php">📊 <span class="nav-text">Dashboard</span></a></li>
    <li><a href="/AAttendance/demo.php">🎮 <span class="nav-text">Demo</span></a></li>
    <li><a href="/AAttendance/display.php" target="_blank">📺 <span class="nav-text">Display</span> <span class="nav-badge">LIVE</span></a></li>
    <li><a href="/AAttendance/admin/students.php">👥 <span class="nav-text">Students</span></a></li>
    <li><a href="/AAttendance/admin/attendance.php" class="active">📋 <span class="nav-text">Attendance</span></a></li>
  </ul>
</nav>

<div class="page-wrapper">
<div class="container">

  <!-- Header -->
  <div class="page-header">
    <div class="header-row">
      <div>
        <h1>📋 Attendance Log</h1>
        <p>Filter, view and export attendance records by date</p>
      </div>
      <button class="btn btn-success" id="btn-export">⬇️ Export CSV</button>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="glass-card" style="margin-bottom:1.5rem">
    <div style="display:flex;align-items:flex-end;gap:1rem;flex-wrap:wrap">
      <div class="form-group" style="flex:1;min-width:180px">
        <label class="form-label">Filter by Date</label>
        <input type="date" class="form-control" id="filter-date" value="<?= $today ?>">
      </div>
      <button class="btn btn-primary" id="btn-filter">🔍 Filter</button>
      <span style="color:var(--text-secondary);font-size:.85rem">
        Showing <strong style="color:var(--cyan)" id="record-count">0</strong> records
      </span>
    </div>
  </div>

  <!-- Attendance Table -->
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Roll No</th>
          <th>Branch</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="att-log-tbody">
        <tr><td colspan="7" class="no-data"><div class="spinner"></div></td></tr>
      </tbody>
    </table>
  </div>

</div>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
