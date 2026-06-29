<?php
// ============================================================
//  api/export_attendance.php
//  GET /api/export_attendance.php?date=YYYY-MM-DD
//  Outputs CSV download directly
// ============================================================
require_once __DIR__ . '/../config.php';

$date = isset($_GET['date']) ? sanitize($_GET['date']) : date('Y-m-d');

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    die('Invalid date format');
}

$db = getDB();
$stmt = $db->prepare(
    "SELECT s.name, s.roll_no, s.branch, a.date, a.time, a.status, a.marked_by
     FROM attendance a
     INNER JOIN students s ON s.id = a.student_id
     WHERE a.date = ?
     ORDER BY a.time ASC"
);
$stmt->bind_param('s', $date);
$stmt->execute();
$result = $stmt->get_result();

// Output as CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="attendance_' . $date . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Name', 'Roll No', 'Branch', 'Date', 'Time', 'Status', 'Marked By']);

while ($row = $result->fetch_assoc()) {
    fputcsv($out, [
        $row['name'],
        $row['roll_no'],
        $row['branch'],
        $row['date'],
        $row['time'],
        $row['status'],
        $row['marked_by']
    ]);
}
fclose($out);
exit;
