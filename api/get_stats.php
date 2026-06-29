<?php
// ============================================================
//  api/get_stats.php
//  GET /api/get_stats.php
//  Returns dashboard statistics as JSON
// ============================================================

require_once __DIR__ . '/../config.php';
setApiHeaders();

$db    = getDB();
$today = date('Y-m-d');

// Total students
$totalRes   = $db->query("SELECT COUNT(*) AS cnt FROM students");
$total      = $totalRes->fetch_assoc()['cnt'];

// Present today
$presentRes = $db->query(
    "SELECT COUNT(*) AS cnt FROM attendance WHERE date = '$today' AND status = 'Present'"
);
$present    = $presentRes->fetch_assoc()['cnt'];

// Absent = total - present
$absent     = $total - $present;

// Last scanned
$lastRes = $db->query(
    "SELECT s.name, s.roll_no, s.branch, s.photo, ls.scan_time,
            COALESCE(a.status, 'Not Marked') AS status
     FROM last_scan ls
     INNER JOIN students s ON s.id = ls.student_id
     LEFT JOIN attendance a ON a.student_id = ls.student_id AND a.date = '$today'
     ORDER BY ls.scan_time DESC LIMIT 1"
);
$lastStudent = $lastRes && $lastRes->num_rows > 0 ? $lastRes->fetch_assoc() : null;
if ($lastStudent) {
    $lastStudent['photo_url'] = PHOTOS_URL . ($lastStudent['photo'] ?: 'default.png');
}

// Today's attendance list
$listRes = $db->query(
    "SELECT s.name, s.roll_no, s.branch, s.photo,
            a.time, COALESCE(a.status, 'Not Marked') AS status, a.marked_by
     FROM students s
     LEFT JOIN attendance a ON a.student_id = s.id AND a.date = '$today'
     ORDER BY s.name ASC"
);
$list = [];
while ($row = $listRes->fetch_assoc()) {
    $row['photo_url'] = PHOTOS_URL . ($row['photo'] ?: 'default.png');
    $list[] = $row;
}

jsonResponse([
    'success'      => true,
    'total'        => (int)$total,
    'present'      => (int)$present,
    'absent'       => (int)$absent,
    'last_student' => $lastStudent,
    'list'         => $list,
    'date'         => $today,
    'time'         => date('H:i:s')
]);
