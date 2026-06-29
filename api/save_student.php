<?php
// ============================================================
//  api/save_student.php — Add or Edit student
//  POST: id(optional), name, roll_no, branch, rfid_uid, photo(file)
// ============================================================
require_once __DIR__ . '/../config.php';
setApiHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST required'], 405);
}

$id       = isset($_POST['id'])       ? (int)$_POST['id']           : 0;
$name     = isset($_POST['name'])     ? sanitize($_POST['name'])     : '';
$roll_no  = isset($_POST['roll_no'])  ? sanitize($_POST['roll_no'])  : '';
$branch   = isset($_POST['branch'])   ? sanitize($_POST['branch'])   : '';
$rfid_uid = isset($_POST['rfid_uid']) ? sanitize($_POST['rfid_uid']) : null;

if (empty($name) || empty($roll_no) || empty($branch)) {
    jsonResponse(['success' => false, 'message' => 'Name, Roll No and Branch are required'], 400);
}

$db    = getDB();
$photo = null;

// ── Handle photo upload ───────────────────────────────────
if (!empty($_FILES['photo']['tmp_name'])) {
    $file    = $_FILES['photo'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        jsonResponse(['success' => false, 'message' => 'Invalid photo format'], 400);
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        jsonResponse(['success' => false, 'message' => 'Photo must be < 5MB'], 400);
    }

    $filename = 'student_' . time() . '_' . uniqid() . '.' . $ext;
    $dest     = PHOTOS_DIR . $filename;

    if (!is_dir(PHOTOS_DIR)) {
        mkdir(PHOTOS_DIR, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        jsonResponse(['success' => false, 'message' => 'Failed to save photo'], 500);
    }
    $photo = $filename;
}

$rfid_uid = ($rfid_uid === '') ? null : $rfid_uid;

if ($id > 0) {
    // ── UPDATE ────────────────────────────────────────────
    if ($photo) {
        $stmt = $db->prepare(
            "UPDATE students SET name=?, roll_no=?, branch=?, rfid_uid=?, photo=? WHERE id=?"
        );
        $stmt->bind_param('sssssi', $name, $roll_no, $branch, $rfid_uid, $photo, $id);
    } else {
        $stmt = $db->prepare(
            "UPDATE students SET name=?, roll_no=?, branch=?, rfid_uid=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $name, $roll_no, $branch, $rfid_uid, $id);
    }
} else {
    // ── INSERT ────────────────────────────────────────────
    $photoName = $photo ?? 'default.png';
    $stmt = $db->prepare(
        "INSERT INTO students (name, roll_no, branch, rfid_uid, photo) VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param('sssss', $name, $roll_no, $branch, $rfid_uid, $photoName);
}

if (!$stmt->execute()) {
    // Check for duplicate roll_no / rfid_uid
    if ($db->errno === 1062) {
        jsonResponse(['success' => false, 'message' => 'Roll No or RFID UID already exists'], 409);
    }
    jsonResponse(['success' => false, 'message' => 'Database error: ' . $db->error], 500);
}

$newId = $id > 0 ? $id : $db->insert_id;
jsonResponse([
    'success' => true,
    'message' => $id > 0 ? 'Student updated successfully' : 'Student added successfully',
    'id'      => $newId
]);
