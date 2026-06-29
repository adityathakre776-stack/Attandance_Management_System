<?php
// ============================================================
//  api/get_last_student.php
//  GET /api/get_last_student.php
//
//  Returns the most recently scanned student.
//  Called by:
//    • display.php  (every 1 second via AJAX)
//    • ESP32        (every 2 seconds via HTTP GET)
//
//  Response JSON:
//  {
//    "success": true,
//    "name": "Aditya Sharma",
//    "roll": "CS101",
//    "branch": "Computer Science",
//    "photo": "student1.jpg",
//    "photo_url": "http://host/AAttendance/photos/student1.jpg",
//    "thumb_url": "http://host/AAttendance/api/get_thumbnail.php?photo=student1.jpg&size=80",
//    "status": "Present",
//    "scan_time": "2025-06-15 14:32:00",
//    "student_id": 1
//  }
// ============================================================

require_once __DIR__ . '/../config.php';
setApiHeaders();

$db = getDB();

$sql = "
    SELECT
        s.id          AS student_id,
        s.name,
        s.roll_no     AS roll,
        s.branch,
        s.photo,
        ls.scan_time,
        COALESCE(a.status, 'Not Marked') AS status
    FROM last_scan ls
    INNER JOIN students s ON s.id = ls.student_id
    LEFT JOIN attendance a
           ON a.student_id = ls.student_id
          AND a.date = DATE(ls.scan_time)
    ORDER BY ls.scan_time DESC
    LIMIT 1
";

$result = $db->query($sql);

if (!$result || $result->num_rows === 0) {
    // No scan yet — return empty state
    jsonResponse([
        'success'    => false,
        'message'    => 'No scan recorded yet',
        'name'       => '—',
        'roll'       => '—',
        'branch'     => '—',
        'photo'      => 'default.png',
        'photo_url'  => PHOTOS_URL . 'default.png',
        'thumb_url'  => BASE_URL . '/api/get_thumbnail.php?photo=default.png&size=80',
        'status'     => '—',
        'scan_time'  => null,
        'student_id' => null
    ]);
}

$row = $result->fetch_assoc();
$photo            = $row['photo'] ?: 'default.png';
$row['photo_url'] = PHOTOS_URL . $photo;
$row['thumb_url'] = BASE_URL . '/api/get_thumbnail.php?photo=' . urlencode($photo) . '&size=80';
$row['success']   = true;

jsonResponse($row);
