<?php
// ============================================================
//  api/mark_attendance.php
//  POST /api/mark_attendance.php
//  Body (form-data or JSON): student_id, [status], [marked_by]
//
//  Marks attendance for today.
//  If already marked, returns existing record without duplicate.
// ============================================================

require_once __DIR__ . '/../config.php';
setApiHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST method required'], 405);
}

// ── Parse input (supports both form-data and raw JSON) ────
$input = $_POST;
if (empty($input)) {
    $raw   = file_get_contents('php://input');
    $input = json_decode($raw, true) ?? [];
}

$student_id = isset($input['student_id']) ? (int)$input['student_id'] : 0;
$status     = isset($input['status'])     ? sanitize($input['status'])     : 'Present';
$marked_by  = isset($input['marked_by'])  ? sanitize($input['marked_by'])  : 'Demo';

if ($student_id <= 0) {
    jsonResponse(['success' => false, 'message' => 'Invalid student_id'], 400);
}

// ── Validate status ───────────────────────────────────────
$allowed_statuses = ['Present', 'Absent', 'Late'];
if (!in_array($status, $allowed_statuses)) {
    $status = 'Present';
}

$db   = getDB();
$today = date('Y-m-d');
$time  = date('H:i:s');

// ── Verify student exists ─────────────────────────────────
$chk = $db->prepare("SELECT id, name FROM students WHERE id = ? LIMIT 1");
$chk->bind_param('i', $student_id);
$chk->execute();
$chkResult = $chk->get_result();

if ($chkResult->num_rows === 0) {
    jsonResponse(['success' => false, 'message' => 'Student not found'], 404);
}
$student = $chkResult->fetch_assoc();

// ── Check for existing record today ───────────────────────
$exist = $db->prepare(
    "SELECT id, status, time FROM attendance
      WHERE student_id = ? AND date = ? LIMIT 1"
);
$exist->bind_param('is', $student_id, $today);
$exist->execute();
$existResult = $exist->get_result();

if ($existResult->num_rows > 0) {
    $existing = $existResult->fetch_assoc();
    jsonResponse([
        'success'    => true,
        'already_marked' => true,
        'message'    => $student['name'] . ' already marked ' . $existing['status'] . ' at ' . $existing['time'],
        'status'     => $existing['status'],
        'time'       => $existing['time'],
        'student_id' => $student_id
    ]);
}

// ── Insert attendance record ──────────────────────────────
$ins = $db->prepare(
    "INSERT INTO attendance (student_id, date, time, status, marked_by)
     VALUES (?, ?, ?, ?, ?)"
);
$ins->bind_param('issss', $student_id, $today, $time, $status, $marked_by);

if (!$ins->execute()) {
    jsonResponse(['success' => false, 'message' => 'Failed to mark attendance: ' . $db->error], 500);
}

jsonResponse([
    'success'        => true,
    'already_marked' => false,
    'message'        => $student['name'] . ' marked ' . $status . ' successfully!',
    'status'         => $status,
    'time'           => $time,
    'student_id'     => $student_id
]);
