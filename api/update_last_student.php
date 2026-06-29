<?php
// ============================================================
//  api/update_last_student.php
//  POST /api/update_last_student.php
//  Body: student_id
//
//  Upserts the last_scan table (always keeps only 1 active row).
//  Called by demo.php buttons and future RFID webhook.
// ============================================================

require_once __DIR__ . '/../config.php';
setApiHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST method required'], 405);
}

// ── Parse input ───────────────────────────────────────────
$input = $_POST;
if (empty($input)) {
    $raw   = file_get_contents('php://input');
    $input = json_decode($raw, true) ?? [];
}

$student_id = isset($input['student_id']) ? (int)$input['student_id'] : 0;

if ($student_id <= 0) {
    jsonResponse(['success' => false, 'message' => 'Invalid student_id'], 400);
}

$db = getDB();

// ── Verify student exists ─────────────────────────────────
$chk = $db->prepare("SELECT id FROM students WHERE id = ? LIMIT 1");
$chk->bind_param('i', $student_id);
$chk->execute();
if ($chk->get_result()->num_rows === 0) {
    jsonResponse(['success' => false, 'message' => 'Student not found'], 404);
}

// ── Upsert: delete old row, insert new ───────────────────
// Using TRUNCATE + INSERT keeps it simple (single-row table design).
// Alternative: INSERT ... ON DUPLICATE KEY UPDATE (requires unique key on id=1)
$db->query("DELETE FROM last_scan");

$ins = $db->prepare("INSERT INTO last_scan (student_id, scan_time) VALUES (?, NOW())");
$ins->bind_param('i', $student_id);

if (!$ins->execute()) {
    jsonResponse(['success' => false, 'message' => 'Failed to update last scan: ' . $db->error], 500);
}

jsonResponse([
    'success'    => true,
    'message'    => 'Last scan updated',
    'student_id' => $student_id,
    'scan_time'  => date('Y-m-d H:i:s')
]);
