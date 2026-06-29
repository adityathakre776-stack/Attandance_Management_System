<?php
// ============================================================
//  api/get_students.php — Full student list for admin
// ============================================================
require_once __DIR__ . '/../config.php';
setApiHeaders();

$db     = getDB();
$search = isset($_GET['q']) ? '%' . sanitize($_GET['q']) . '%' : '%';

$stmt = $db->prepare(
    "SELECT id, name, roll_no, branch, rfid_uid, photo FROM students
     WHERE name LIKE ? OR roll_no LIKE ? OR branch LIKE ?
     ORDER BY name ASC"
);
$stmt->bind_param('sss', $search, $search, $search);
$stmt->execute();
$result   = $stmt->get_result();
$students = [];
while ($row = $result->fetch_assoc()) {
    $row['photo_url'] = PHOTOS_URL . ($row['photo'] ?: 'default.png');
    $students[] = $row;
}
jsonResponse(['success' => true, 'students' => $students]);
