/* ============================================================
   app.js — Smart RFID Attendance System
   Handles: AJAX, toasts, dashboard refresh, demo buttons,
            display page polling, admin modals
   ============================================================ */

'use strict';

// ── Global Config ─────────────────────────────────────────
const API_BASE        = '/AAttendance/api/';         // absolute — works from any page/subfolder
const DEFAULT_PHOTO   = '/AAttendance/photos/default.png';  // absolute fallback photo path
const REFRESH_DASHBOARD = 5000;   // ms — dashboard auto-refresh
const REFRESH_DISPLAY   = 1000;   // ms — display.php auto-refresh

// ── Toast Notification System ─────────────────────────────
const Toast = (() => {
  let container = null;

  function ensureContainer() {
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.id = 'toast-container';
      document.body.appendChild(container);
    }
  }

  const ICONS = {
    success: '✅',
    error:   '❌',
    warning: '⚠️',
    info:    'ℹ️'
  };

  function show(title, msg = '', type = 'info', duration = 3500) {
    ensureContainer();
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
      <span class="toast-icon">${ICONS[type] || ICONS.info}</span>
      <div class="toast-body">
        <div class="toast-title">${title}</div>
        ${msg ? `<div class="toast-msg">${msg}</div>` : ''}
      </div>
    `;
    container.appendChild(toast);
    requestAnimationFrame(() => {
      requestAnimationFrame(() => toast.classList.add('show'));
    });
    setTimeout(() => {
      toast.classList.remove('show');
      toast.classList.add('hide');
      setTimeout(() => toast.remove(), 400);
    }, duration);
    return toast;
  }

  return { show };
})();

// ── AJAX Helpers ──────────────────────────────────────────
async function apiFetch(endpoint, options = {}) {
  try {
    // Support both full URLs and short endpoint names
    const url = endpoint.startsWith('http') || endpoint.startsWith('/')
      ? endpoint
      : API_BASE + endpoint;
    const res = await fetch(url, options);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return await res.json();
  } catch (err) {
    console.error('[API Error]', endpoint, err.message);
    return { success: false, message: err.message };
  }
}

async function apiPost(endpoint, data = {}) {
  const body = new FormData();
  Object.entries(data).forEach(([k, v]) => body.append(k, v));
  return apiFetch(endpoint, { method: 'POST', body });
}

// ── Format Helpers ────────────────────────────────────────
function formatTime(ts) {
  if (!ts) return '—';
  try {
    const d = new Date(ts.replace(' ', 'T'));
    return d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
  } catch { return ts; }
}

function formatDateTime(ts) {
  if (!ts) return '—';
  try {
    const d = new Date(ts.replace(' ', 'T'));
    return d.toLocaleString('en-IN', {
      day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit'
    });
  } catch { return ts; }
}

function badgeHtml(status) {
  const map = {
    'Present':    'badge-present',
    'Absent':     'badge-absent',
    'Late':       'badge-late',
    'Not Marked': 'badge-default'
  };
  const cls = map[status] || 'badge-default';
  return `<span class="badge ${cls}">${status || 'Not Marked'}</span>`;
}

// ── Live Clock ────────────────────────────────────────────
function startClock(el, dateEl) {
  function tick() {
    const now = new Date();
    if (el)     el.textContent = now.toLocaleTimeString('en-IN', { hour12: false });
    if (dateEl) dateEl.textContent = now.toLocaleDateString('en-IN', {
      weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
  }
  tick();
  setInterval(tick, 1000);
}

// ── Safe onerror fallback helper ──────────────────────────
// Called inline: onerror="imgFallback(this)"
window.imgFallback = function(img) {
  img.onerror = null;  // prevent infinite loop
  img.src = DEFAULT_PHOTO;
};

// ══════════════════════════════════════════════════════════
//  DASHBOARD PAGE
//  Note: dashboard.php has its own unified dashboardRefresh()
//  that calls get_stats.php directly. Dashboard.init() skips
//  if that function exists (checked via window property).
// ══════════════════════════════════════════════════════════
const Dashboard = (() => {

  async function refresh() {
    const data = await apiFetch('get_stats.php');
    if (!data || !data.success) return;

    setEl('stat-total',   data.total);
    setEl('stat-present', data.present);
    setEl('stat-absent',  data.absent);
    setEl('stat-time',    data.time);

    if (data.last_student) {
      const ls = data.last_student;
      setImg('last-photo', ls.photo_url, ls.name);
      setEl('last-name',   ls.name);
      setEl('last-roll',   ls.roll_no);
      setEl('last-branch', ls.branch);
      setEl('last-time',   formatTime(ls.scan_time));
      setHtml('last-status', badgeHtml(ls.status));
    }

    renderAttendanceTable(data.list);
  }

  function renderAttendanceTable(list) {
    const tbody = document.getElementById('att-tbody');
    if (!tbody) return;
    if (!list || list.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6" class="no-data"><div class="no-data-icon">📋</div><p>No attendance recorded today</p></td></tr>`;
      return;
    }
    tbody.innerHTML = list.map((s, i) => `
      <tr>
        <td><strong>${i + 1}</strong></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <img src="${s.photo_url}" alt="${s.name}" class="avatar" onerror="imgFallback(this)">
            <strong>${s.name}</strong>
          </div>
        </td>
        <td><code style="color:var(--cyan);font-size:0.82rem">${s.roll_no}</code></td>
        <td>${s.branch}</td>
        <td>${s.time ? s.time.substring(0,8) : '<span style="color:var(--text-muted)">—</span>'}</td>
        <td>${badgeHtml(s.status)}</td>
      </tr>
    `).join('');
  }

  function init() {
    if (!document.getElementById('stat-total')) return;
    // Skip if dashboard.php already registered its own unified refresh
    if (typeof window.dashboardRefresh === 'function') return;
    refresh();
    setInterval(refresh, REFRESH_DASHBOARD);
  }

  return { init, refresh };
})();

// ══════════════════════════════════════════════════════════
//  DEMO PAGE
// ══════════════════════════════════════════════════════════
const Demo = (() => {
  let markingInProgress = false;

  async function markStudent(studentId, cardEl) {
    if (markingInProgress) return;
    markingInProgress = true;
    console.log('[Demo] Marking student ID:', studentId);

    cardEl.classList.add('scanning');
    const btn = cardEl.querySelector('.demo-btn');
    const origText = btn ? btn.innerHTML : '';
    if (btn) btn.innerHTML = `<span class="spinner"></span> Marking...`;

    try {
      // 1. Mark attendance
      const attRes = await apiPost('mark_attendance.php', {
        student_id: studentId,
        marked_by:  'Demo'
      });
      console.log('[Demo] mark_attendance:', attRes);

      // 2. Update last scan (so display.php and ESP32 pick it up)
      const scanRes = await apiPost('update_last_student.php', { student_id: studentId });
      console.log('[Demo] update_last_student:', scanRes);

      // 3. Update the badge on this card
      const badge = cardEl.querySelector('.demo-status-badge');
      if (attRes.already_marked) {
        Toast.show('Already Marked', attRes.message, 'warning');
        if (badge) {
          badge.textContent = attRes.status;
          badge.className   = 'demo-status-badge ' + (attRes.status || '').toLowerCase();
        }
      } else if (attRes.success) {
        Toast.show('Attendance Marked! ✅', attRes.message, 'success');
        if (badge) {
          badge.textContent = 'Present';
          badge.className   = 'demo-status-badge present';
        }
      } else {
        console.error('[Demo] API error:', attRes);
        Toast.show('Error', attRes.message || 'Something went wrong', 'error');
      }

    } catch (err) {
      console.error('[Demo] Exception:', err);
      Toast.show('Error', err.message, 'error');
    } finally {
      if (btn) btn.innerHTML = origText;
      cardEl.classList.remove('scanning');
      markingInProgress = false;
    }
  }

  function init() {
    const cards = document.querySelectorAll('.demo-card[data-student-id]');
    if (!cards.length) return;

    cards.forEach(card => {
      card.addEventListener('click', () => markStudent(card.dataset.studentId, card));
      card.setAttribute('tabindex', '0');
      card.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') markStudent(card.dataset.studentId, card);
      });
    });
  }

  return { init };
})();

// ══════════════════════════════════════════════════════════
//  DISPLAY PAGE  (polls every 1 second)
// ══════════════════════════════════════════════════════════
const Display = (() => {
  let lastStudentId = null;
  let lastScanTime  = null;

  async function poll() {
    const data = await apiFetch('get_last_student.php');
    if (!data || !data.success || !data.student_id) return showIdle();

    const changed = (data.student_id !== lastStudentId) || (data.scan_time !== lastScanTime);
    if (!changed) return;

    lastStudentId = data.student_id;
    lastScanTime  = data.scan_time;

    const card = document.getElementById('scan-card');
    if (!card) return;

    card.style.opacity = '0';
    setTimeout(() => {
      setImg('scan-photo', data.photo_url, data.name);
      setEl('scan-name',   data.name);
      setEl('scan-roll',   data.roll);
      setEl('scan-branch', data.branch);
      setEl('scan-time',   formatTime(data.scan_time));
      setHtml('scan-status', badgeHtml(data.status));

      card.style.borderColor = data.status === 'Present' ? 'var(--green)' : 'var(--red)';
      card.style.opacity = '1';
      card.classList.remove('scan-new-enter');
      void card.offsetWidth;  // force reflow for animation restart
      card.classList.add('scan-new-enter');

      document.getElementById('idle-state')?.classList.add('hidden');
      card.classList.remove('hidden');
    }, 200);
  }

  function showIdle() {
    document.getElementById('idle-state')?.classList.remove('hidden');
    document.getElementById('scan-card')?.classList.add('hidden');
  }

  function init() {
    if (!document.getElementById('scan-card') && !document.getElementById('idle-state')) return;
    poll();
    setInterval(poll, REFRESH_DISPLAY);
  }

  return { init };
})();

// ══════════════════════════════════════════════════════════
//  ADMIN — Students
// ══════════════════════════════════════════════════════════
const AdminStudents = (() => {
  let students = [];

  async function load(query = '') {
    const qs   = query ? `?q=${encodeURIComponent(query)}` : '';
    const data = await apiFetch('get_students.php' + qs);
    if (!data || !data.success) return;
    students = data.students || [];
    render();
  }

  function render() {
    const tbody = document.getElementById('students-tbody');
    if (!tbody) return;
    if (!students.length) {
      tbody.innerHTML = `<tr><td colspan="7" class="no-data"><div class="no-data-icon">👤</div><p>No students found</p></td></tr>`;
      return;
    }
    tbody.innerHTML = students.map(s => `
      <tr data-id="${s.id}">
        <td><strong>${s.id}</strong></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <img src="${s.photo_url}" alt="${s.name}" class="avatar" onerror="imgFallback(this)">
            <strong>${s.name}</strong>
          </div>
        </td>
        <td><code style="color:var(--cyan);font-size:0.82rem">${s.roll_no}</code></td>
        <td>${s.branch}</td>
        <td><code style="color:var(--text-muted);font-size:0.78rem">${s.rfid_uid || '<span style="color:var(--text-muted);font-style:italic">Not set</span>'}</code></td>
        <td>
          <div style="display:flex;gap:6px">
            <button class="btn btn-ghost btn-sm" onclick="AdminStudents.edit(${s.id})">✏️ Edit</button>
            <button class="btn btn-danger btn-sm" onclick="AdminStudents.confirmDelete(${s.id}, '${s.name.replace(/'/g, "\\'")}')">🗑️</button>
          </div>
        </td>
      </tr>
    `).join('');
  }

  function openModal(student = null) {
    const modal = document.getElementById('student-modal');
    const title = document.getElementById('modal-title');
    if (!modal) return;

    document.getElementById('student-form').reset();
    document.getElementById('field-id').value     = student?.id     || '';
    document.getElementById('field-name').value   = student?.name   || '';
    document.getElementById('field-roll').value   = student?.roll_no || '';
    document.getElementById('field-branch').value = student?.branch  || '';
    document.getElementById('field-rfid').value   = student?.rfid_uid || '';

    const preview = document.getElementById('photo-preview');
    if (preview) preview.src = student?.photo_url || DEFAULT_PHOTO;

    if (title) title.textContent = student ? '✏️ Edit Student' : '➕ Add Student';
    modal.classList.add('open');
  }

  function edit(id) {
    const s = students.find(x => x.id == id);
    if (s) openModal(s);
  }

  function confirmDelete(id, name) {
    if (!confirm(`Delete student "${name}"?\nThis will also remove all their attendance records.`)) return;
    deleteStudent(id);
  }

  async function deleteStudent(id) {
    const res = await apiPost('delete_student.php', { student_id: id });
    if (res && res.success) {
      Toast.show('Deleted', res.message, 'success');
      load();
    } else {
      Toast.show('Error', res?.message || 'Delete failed', 'error');
    }
  }

  async function submitForm(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const res = await apiFetch('save_student.php', { method: 'POST', body: formData });
    if (res && res.success) {
      Toast.show('Saved!', res.message, 'success');
      document.getElementById('student-modal')?.classList.remove('open');
      load();
    } else {
      Toast.show('Error', res?.message || 'Save failed', 'error');
    }
  }

  function init() {
    if (!document.getElementById('students-tbody')) return;
    load();

    // Search with debounce
    const search = document.getElementById('student-search');
    if (search) {
      let timer;
      search.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => load(search.value.trim()), 350);
      });
    }

    document.getElementById('btn-add-student')?.addEventListener('click', () => openModal());
    document.getElementById('student-form')?.addEventListener('submit', submitForm);

    // Modal close buttons
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
      btn.addEventListener('click', () => {
        document.getElementById(btn.dataset.modalClose)?.classList.remove('open');
      });
    });

    // Photo file preview
    document.getElementById('field-photo')?.addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        const preview = document.getElementById('photo-preview');
        if (preview) preview.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  return { init, load, edit, confirmDelete };
})();

// ══════════════════════════════════════════════════════════
//  ADMIN — Attendance Log
// ══════════════════════════════════════════════════════════
const AdminAttendance = (() => {
  let records = [];

  async function load() {
    const date = document.getElementById('filter-date')?.value || '';
    const qs   = date ? `?date=${encodeURIComponent(date)}` : '';
    const data = await apiFetch('get_attendance.php' + qs);
    if (!data || !data.success) return;
    records = data.records || [];
    render();
    const countEl = document.getElementById('record-count');
    if (countEl) countEl.textContent = records.length;
  }

  function render() {
    const tbody = document.getElementById('att-log-tbody');
    if (!tbody) return;
    if (!records.length) {
      tbody.innerHTML = `<tr><td colspan="7" class="no-data"><div class="no-data-icon">📅</div><p>No records for this date</p></td></tr>`;
      return;
    }
    tbody.innerHTML = records.map((r, i) => `
      <tr>
        <td><strong>${i + 1}</strong></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <img src="${r.photo_url}" alt="${r.name}" class="avatar" onerror="imgFallback(this)">
            <strong>${r.name}</strong>
          </div>
        </td>
        <td><code style="color:var(--cyan);font-size:0.82rem">${r.roll_no}</code></td>
        <td>${r.branch}</td>
        <td>${r.date || '—'}</td>
        <td>${r.time || '—'}</td>
        <td>${badgeHtml(r.status)}</td>
      </tr>
    `).join('');
  }

  function exportCSV() {
    if (!records.length) { Toast.show('No data', 'Nothing to export', 'warning'); return; }
    const headers = ['#', 'Name', 'Roll No', 'Branch', 'Date', 'Time', 'Status'];
    const rows    = records.map((r, i) => [i + 1, r.name, r.roll_no, r.branch, r.date, r.time, r.status]);
    const csv     = [headers, ...rows].map(row => row.map(v => `"${v}"`).join(',')).join('\n');
    const blob    = new Blob([csv], { type: 'text/csv' });
    const url     = URL.createObjectURL(blob);
    const a       = document.createElement('a');
    a.href        = url;
    a.download    = `attendance_${document.getElementById('filter-date')?.value || 'export'}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    Toast.show('Exported!', `${records.length} records downloaded`, 'success');
  }

  function init() {
    if (!document.getElementById('att-log-tbody')) return;
    // Default to today's date
    const dateInput = document.getElementById('filter-date');
    if (dateInput && !dateInput.value) {
      dateInput.value = new Date().toISOString().split('T')[0];
    }
    load();
    document.getElementById('btn-filter')?.addEventListener('click', load);
    document.getElementById('btn-export')?.addEventListener('click', exportCSV);
  }

  return { init };
})();

// ── DOM Helpers ───────────────────────────────────────────
function setEl(id, val) {
  const el = document.getElementById(id);
  if (el) el.textContent = (val !== null && val !== undefined) ? val : '—';
}
function setHtml(id, html) {
  const el = document.getElementById(id);
  if (el) el.innerHTML = html;
}
function setImg(id, src, alt = '') {
  const el = document.getElementById(id);
  if (el) {
    el.src   = src || DEFAULT_PHOTO;
    el.alt   = alt;
    el.onerror = () => { el.onerror = null; el.src = DEFAULT_PHOTO; };
  }
}

// ── Bootstrap all modules on DOM ready ───────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Nav active link highlight
  document.querySelectorAll('.nav-links a').forEach(a => {
    const href = a.getAttribute('href') || '';
    if (window.location.pathname === href ||
        window.location.pathname.endsWith(href)) {
      a.classList.add('active');
    }
  });

  // Modal: click outside to close
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });

  // Init all modules (each guards itself with a DOM check)
  Dashboard.init();
  Demo.init();
  Display.init();
  AdminStudents.init();
  AdminAttendance.init();

  startClock(
    document.getElementById('live-clock'),
    document.getElementById('live-date')
  );
});
