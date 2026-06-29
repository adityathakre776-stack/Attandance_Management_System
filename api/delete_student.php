<?php
// ============================================================
//  api/delete_student.php
//  POST: student_id
// ============================================================
require_once __DIR__ . '/../config.php';
setApiHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST required'], 405);
}

$input = $_POST ?: (json_decode(file_get_contents('php://input'), true) ?? []);
$id    = isset($input['student_id']) ? (int)$input['student_id'] : 0;

if ($id <= 0) {
    jsonResponse(['success' => false, 'message' => 'Invalid student_id'], 400);
}

$db   = getDB();
$stmt = $db->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param('i', $id);

if (!$stmt->execute() || $stmt->affected_rows === 0) {
    jsonResponse(['success' => false, 'message' => 'Student not found or delete failed'], 404);
}

jsonResponse(['success' => true, 'message' => 'Student deleted successfully']);
