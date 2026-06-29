<?php
// ============================================================
//  api/get_student.php
//  GET /api/get_student.php?id=1
//  GET /api/get_student.php?rfid=A1B2C3D4
//
//  Returns full student data as JSON
// ============================================================

require_once __DIR__ . '/../config.php';
setApiHeaders();

$db = getDB();

// ── Determine lookup mode ─────────────────────────────────
if (!empty($_GET['id'])) {
    $field = 'id';
    $value = (int)$_GET['id'];
} elseif (!empty($_GET['rfid'])) {
    $field = 'rfid_uid';
    $value = sanitize($_GET['rfid']);
} else {
    jsonResponse(['success' => false, 'message' => 'Missing parameter: id or rfid'], 400);
}

// ── Query ─────────────────────────────────────────────────
$stmt = $db->prepare(
    "SELECT id, name, roll_no, branch, rfid_uid, photo
       FROM students
      WHERE `$field` = ?
      LIMIT 1"
);

if ($field === 'id') {
    $stmt->bind_param('i', $value);
} else {
    $stmt->bind_param('s', $value);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonResponse(['success' => false, 'message' => 'Student not found'], 404);
}

$student = $result->fetch_assoc();
$student['photo_url'] = PHOTOS_URL . ($student['photo'] ?: 'default.png');

jsonResponse(['success' => true, 'student' => $student]);
