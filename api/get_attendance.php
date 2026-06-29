<?php
// ============================================================
//  api/get_attendance.php — Attendance log for admin
//  GET params: date (YYYY-MM-DD), student_id
// ============================================================
require_once __DIR__ . '/../config.php';
setApiHeaders();

$db     = getDB();
$date   = isset($_GET['date'])       ? sanitize($_GET['date'])       : date('Y-m-d');
$sid    = isset($_GET['student_id']) ? (int)$_GET['student_id']      : 0;

$where  = "a.date = ?";
$params = [$date];
$types  = 's';

if ($sid > 0) {
    $where  .= " AND a.student_id = ?";
    $params[] = $sid;
    $types   .= 'i';
}

$stmt = $db->prepare(
    "SELECT a.id, s.name, s.roll_no, s.branch, s.photo,
            a.date, a.time, a.status, a.marked_by
     FROM attendance a
     INNER JOIN students s ON s.id = a.student_id
     WHERE $where
     ORDER BY a.time ASC"
);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result  = $stmt->get_result();
$records = [];
while ($row = $result->fetch_assoc()) {
    $row['photo_url'] = PHOTOS_URL . ($row['photo'] ?: 'default.png');
    $records[] = $row;
}
jsonResponse(['success' => true, 'records' => $records, 'date' => $date]);
