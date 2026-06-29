<?php
// ============================================================
//  admin/students.php — Student Management
// ============================================================
require_once __DIR__ . '/../config.php';
$activePage = 'students';
// Fix nav paths since we're one level deep
function navHref($path) { return '/AAttendance/' . $path; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students — RFID Attendance Admin</title>
  <meta name="description" content="Manage students — add, edit, delete and upload photos.">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="bg-grid"></div>

<!-- Navigation (hardcoded paths for admin subdir) -->
<nav class="nav">
  <a href="/AAttendance/" class="nav-brand">
    <div class="brand-icon">📡</div>
    <span>RFID<em>Track</em></span>
  </a>
  <ul class="nav-links">
    <li><a href="/AAttendance/dashboard.php">📊 <span class="nav-text">Dashboard</span></a></li>
    <li><a href="/AAttendance/demo.php">🎮 <span class="nav-text">Demo</span></a></li>
    <li><a href="/AAttendance/display.php" target="_blank">📺 <span class="nav-text">Display</span> <span class="nav-badge">LIVE</span></a></li>
    <li><a href="/AAttendance/admin/students.php" class="active">👥 <span class="nav-text">Students</span></a></li>
    <li><a href="/AAttendance/admin/attendance.php">📋 <span class="nav-text">Attendance</span></a></li>
  </ul>
</nav>

<div class="page-wrapper">
<div class="container">

  <!-- Header -->
  <div class="page-header">
    <div class="header-row">
      <div>
        <h1>👥 Student Management</h1>
        <p>Add, edit and manage student records and RFID assignments</p>
      </div>
      <button class="btn btn-primary" id="btn-add-student">➕ Add Student</button>
    </div>
  </div>

  <!-- Toolbar -->
  <div class="toolbar">
    <div class="search-box" style="min-width:280px">
      <span class="search-icon">🔍</span>
      <input type="text" class="form-control" id="student-search"
             placeholder="Search by name, roll, branch...">
    </div>
    <span class="toolbar-spacer"></span>
    <span class="toolbar-title" id="student-count-label"></span>
  </div>

  <!-- Students Table -->
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Student</th>
          <th>Roll No</th>
          <th>Branch</th>
          <th>RFID UID</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="students-tbody">
        <tr><td colspan="6" class="no-data"><div class="spinner"></div></td></tr>
      </tbody>
    </table>
  </div>

</div>
</div>

<!-- Add / Edit Student Modal -->
<div class="modal-overlay" id="student-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title" id="modal-title">➕ Add Student</span>
      <button class="modal-close" data-modal-close="student-modal">✕</button>
    </div>
    <form id="student-form" enctype="multipart/form-data">
      <div class="modal-body">
        <input type="hidden" id="field-id" name="id">

        <!-- Photo Upload -->
        <div class="form-group">
          <label class="form-label">Photo</label>
          <label class="photo-upload-area" for="field-photo">
            <img id="photo-preview" src="../photos/default.png" alt="Preview">
            <p>Click to upload &mdash; <span>Browse</span></p>
            <p style="font-size:.72rem;margin-top:.25rem;color:var(--text-muted)">JPG, PNG, WEBP &bull; Max 5MB</p>
            <input type="file" id="field-photo" name="photo" accept="image/*">
          </label>
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="field-name">Full Name *</label>
            <input type="text" class="form-control" id="field-name" name="name"
                   placeholder="Aditya Sharma" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="field-roll">Roll Number *</label>
            <input type="text" class="form-control" id="field-roll" name="roll_no"
                   placeholder="CS101" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="field-branch">Branch *</label>
            <select class="form-control" id="field-branch" name="branch" required>
              <option value="">Select Branch</option>
              <option value="Computer Science">Computer Science</option>
              <option value="Electronics & Comm.">Electronics & Comm.</option>
              <option value="Mechanical Engineering">Mechanical Engineering</option>
              <option value="Civil Engineering">Civil Engineering</option>
              <option value="Electrical Engineering">Electrical Engineering</option>
              <option value="Information Technology">Information Technology</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="field-rfid">RFID UID <span style="color:var(--text-muted)">(optional)</span></label>
            <input type="text" class="form-control" id="field-rfid" name="rfid_uid"
                   placeholder="A1B2C3D4 (from RC522)">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close="student-modal">Cancel</button>
        <button type="submit" class="btn btn-primary">💾 Save Student</button>
      </div>
    </form>
  </div>
</div>

<script src="../assets/js/app.js"></script>
<script>
// Fix API path for admin subdirectory
const origBase = API_BASE;
// AdminStudents already uses '../api/' internally
document.addEventListener('DOMContentLoaded', () => {
  const countLabel = document.getElementById('student-count-label');
  const origLoad   = AdminStudents.load.bind(AdminStudents);
  // patch to show count
  const observer   = new MutationObserver(() => {
    const rows = document.querySelectorAll('#students-tbody tr:not([colspan])');
    if (countLabel) countLabel.textContent = rows.length + ' student(s)';
  });
  observer.observe(document.getElementById('students-tbody'), { childList: true });
});
</script>
</body>
</html>
