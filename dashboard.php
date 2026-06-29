<?php
// ============================================================
//  dashboard.php — Live Attendance Dashboard
// ============================================================
require_once __DIR__ . '/config.php';
$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — RFID Attendance System</title>
  <meta name="description" content="Live attendance dashboard — track student presence in real time.">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="bg-grid"></div>

<?php require_once __DIR__ . '/includes/nav.php'; ?>

<div class="page-wrapper">
<div class="container">

  <!-- Page Header -->
  <div class="page-header">
    <div class="header-row">
      <div>
        <h1>📊 Live Dashboard</h1>
        <p>Real-time attendance monitoring — auto-refreshes every 5 seconds</p>
      </div>
      <div style="display:flex;align-items:center;gap:1rem">
        <span class="live-dot">Live</span>
        <span style="font-family:'Orbitron',monospace;font-size:0.85rem;color:var(--text-secondary)" id="stat-time"></span>
      </div>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="stats-grid">
    <div class="stat-card cyan">
      <div class="stat-icon">👥</div>
      <div class="stat-info">
        <div class="stat-label">Total Students</div>
        <div class="stat-value" id="stat-total">—</div>
        <div class="stat-sub">Registered</div>
      </div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">✅</div>
      <div class="stat-info">
        <div class="stat-label">Present Today</div>
        <div class="stat-value" id="stat-present">—</div>
        <div class="stat-sub">Marked attendance</div>
      </div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon">❌</div>
      <div class="stat-info">
        <div class="stat-label">Absent Today</div>
        <div class="stat-value" id="stat-absent">—</div>
        <div class="stat-sub">Not yet marked</div>
      </div>
    </div>
    <div class="stat-card purple">
      <div class="stat-icon">📡</div>
      <div class="stat-info">
        <div class="stat-label">Last Scanned</div>
        <div class="stat-value" style="font-size:1.1rem;line-height:1.3" id="last-name">—</div>
        <div class="stat-sub" id="last-roll">—</div>
      </div>
    </div>
  </div>

  <!-- Main Content: Last Scanned + Table -->
  <div class="two-col">

    <!-- Last Scanned Card -->
    <div class="glass-card" style="text-align:center;padding:2rem">
      <div class="section-title">Last Scanned Student</div>
      <img id="last-photo" src="photos/student1.jpg"
           alt="Last student"
           style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--cyan);box-shadow:0 0 30px var(--cyan-glow);margin:0 auto 1.25rem"
           onerror="this.src='photos/default.png'">
      <div style="font-family:'Orbitron',monospace;font-size:1.2rem;font-weight:700;color:var(--text-primary)" id="last-name-card">—</div>
      <div style="color:var(--cyan);font-size:0.85rem;margin:.3rem 0" id="last-roll-card">—</div>
      <div style="color:var(--text-secondary);font-size:0.82rem;margin-bottom:1rem" id="last-branch">—</div>
      <div id="last-status"></div>
      <div style="margin-top:1rem;font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.1em">Scanned at</div>
      <div style="font-family:'Orbitron',monospace;color:var(--cyan);font-size:1rem" id="last-time">—</div>

      <div style="margin-top:1.5rem;display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap">
        <a href="demo.php" class="btn btn-primary btn-sm">🎮 Demo Mode</a>
        <a href="display.php" class="btn btn-ghost btn-sm" target="_blank">📺 Display</a>
      </div>
    </div>

    <!-- Today's Quick Stats Graph -->
    <div class="glass-card">
      <div class="section-title">Today's Attendance Rate</div>
      <div id="chart-wrap" style="padding:1rem 0">
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem">
          <div style="flex:1">
            <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.1em;margin-bottom:.5rem">Present</div>
            <div style="height:10px;background:var(--bg-glass);border-radius:99px;overflow:hidden">
              <div id="bar-present" style="height:100%;background:var(--grad-green);border-radius:99px;width:0%;transition:width .8s ease"></div>
            </div>
          </div>
          <div style="font-family:'Orbitron',monospace;font-size:1.1rem;color:var(--green)" id="pct-present">0%</div>
        </div>
        <div style="display:flex;align-items:center;gap:1rem">
          <div style="flex:1">
            <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.1em;margin-bottom:.5rem">Absent</div>
            <div style="height:10px;background:var(--bg-glass);border-radius:99px;overflow:hidden">
              <div id="bar-absent" style="height:100%;background:var(--grad-red);border-radius:99px;width:0%;transition:width .8s ease"></div>
            </div>
          </div>
          <div style="font-family:'Orbitron',monospace;font-size:1.1rem;color:var(--red)" id="pct-absent">0%</div>
        </div>

        <!-- Donut visual -->
        <div style="text-align:center;margin-top:2rem">
          <svg width="140" height="140" viewBox="0 0 140 140" id="donut-svg">
            <circle cx="70" cy="70" r="54" fill="none" stroke="var(--bg-glass)" stroke-width="16"/>
            <circle cx="70" cy="70" r="54" fill="none" stroke="url(#greenGrad)" stroke-width="16"
                    stroke-dasharray="339.3" stroke-dashoffset="339.3" stroke-linecap="round"
                    transform="rotate(-90 70 70)" id="donut-arc" style="transition:stroke-dashoffset .8s ease"/>
            <defs>
              <linearGradient id="greenGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#00ff88"/>
                <stop offset="100%" stop-color="#00b4d8"/>
              </linearGradient>
            </defs>
            <text x="70" y="65" text-anchor="middle" font-family="Orbitron,monospace" font-size="18" fill="#e8f4fd" font-weight="700" id="donut-pct">0%</text>
            <text x="70" y="84" text-anchor="middle" font-size="9" fill="#7a96b8" letter-spacing="1">PRESENT</text>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <!-- Attendance Table -->
  <div style="margin-top:2rem">
    <div class="toolbar">
      <span class="toolbar-title">📋 Today's Attendance Log</span>
      <span class="toolbar-spacer"></span>
      <a href="admin/attendance.php" class="btn btn-ghost btn-sm">View Full Log →</a>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Roll No</th>
            <th>Branch</th>
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="att-tbody">
          <tr><td colspan="6" class="no-data"><div class="spinner"></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /container -->
</div><!-- /page-wrapper -->

<script src="assets/js/app.js"></script>
<script>
// ── Unified Dashboard Refresh (replaces app.js Dashboard.init for this page) ──
async function dashboardRefresh() {
  const data = await apiFetch('get_stats.php');
  if (!data || !data.success) return;

  // ── Stats cards ──────────────────────────────────────────
  setEl('stat-total',   data.total);
  setEl('stat-present', data.present);
  setEl('stat-absent',  data.absent);
  setEl('stat-time',    data.time);

  // ── Last scanned student ─────────────────────────────────
  if (data.last_student) {
    const ls = data.last_student;
    setImg('last-photo',     ls.photo_url, ls.name);
    setEl('last-name',       ls.name);
    setEl('last-roll',       ls.roll_no);
    setEl('last-name-card',  ls.name);
    setEl('last-roll-card',  ls.roll_no);
    setEl('last-branch',     ls.branch);
    setEl('last-time',       ls.scan_time ? ls.scan_time.substring(11,19) : '—');
    setHtml('last-status',   badgeHtml(ls.status));
  }

  // ── Attendance table ─────────────────────────────────────
  const tbody = document.getElementById('att-tbody');
  if (tbody && data.list) {
    if (!data.list.length) {
      tbody.innerHTML = `<tr><td colspan="6" class="no-data"><div class="no-data-icon">📋</div><p>No attendance recorded today</p></td></tr>`;
    } else {
      tbody.innerHTML = data.list.map((s, i) => `
        <tr>
          <td><strong>${i + 1}</strong></td>
          <td><div style="display:flex;align-items:center;gap:10px">
            <img src="${s.photo_url}" alt="${s.name}" class="avatar" onerror="this.src='photos/default.png'">
            <strong>${s.name}</strong></div></td>
          <td><code style="color:var(--cyan);font-size:0.82rem">${s.roll_no}</code></td>
          <td>${s.branch}</td>
          <td>${s.time ? s.time.substring(0,8) : '<span style="color:var(--text-muted)">—</span>'}</td>
          <td>${badgeHtml(s.status)}</td>
        </tr>`).join('');
    }
  }

  // ── Donut chart + progress bars ──────────────────────────
  const total   = data.total || 0;
  const present = data.present || 0;
  const pct     = total > 0 ? Math.round((present / total) * 100) : 0;
  const absPct  = 100 - pct;
  const circ    = 339.3;

  const bp = document.getElementById('bar-present');
  const ba = document.getElementById('bar-absent');
  const pp = document.getElementById('pct-present');
  const pa = document.getElementById('pct-absent');
  const da = document.getElementById('donut-arc');
  const dp = document.getElementById('donut-pct');

  if (bp) bp.style.width  = pct + '%';
  if (ba) ba.style.width  = absPct + '%';
  if (pp) pp.textContent  = pct + '%';
  if (pa) pa.textContent  = absPct + '%';
  if (da) da.style.strokeDashoffset = circ - (circ * pct / 100);
  if (dp) dp.textContent  = pct + '%';
}

document.addEventListener('DOMContentLoaded', () => {
  dashboardRefresh();                     // immediate first load
  setInterval(dashboardRefresh, 5000);    // then every 5 seconds
});
</script>
</body>
</html>
