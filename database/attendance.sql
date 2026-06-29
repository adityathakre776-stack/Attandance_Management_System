-- ============================================================
--  Smart RFID Attendance System — Database Schema
--  Import this file in phpMyAdmin or via MySQL CLI:
--    mysql -u root -p < attendance.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `attendance_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `attendance_db`;

-- ─────────────────────────────────────────────
--  TABLE: students
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `students` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(100) NOT NULL,
  `roll_no`   VARCHAR(50)  NOT NULL UNIQUE,
  `branch`    VARCHAR(100) NOT NULL,
  `rfid_uid`  VARCHAR(50)  DEFAULT NULL UNIQUE COMMENT 'RC522 card UID — set when RFID is integrated',
  `photo`     VARCHAR(255) DEFAULT 'default.png',
  `created_at` TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────
--  TABLE: attendance
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `attendance` (
  `id`         INT(11)  NOT NULL AUTO_INCREMENT,
  `student_id` INT(11)  NOT NULL,
  `date`       DATE     NOT NULL,
  `time`       TIME     NOT NULL,
  `status`     ENUM('Present','Absent','Late') NOT NULL DEFAULT 'Present',
  `marked_by`  ENUM('RFID','Demo','Manual') DEFAULT 'Demo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_daily` (`student_id`, `date`),
  CONSTRAINT `fk_attendance_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────
--  TABLE: last_scan
--  Stores only the most recent scan (single row)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `last_scan` (
  `id`         INT(11)   NOT NULL AUTO_INCREMENT,
  `student_id` INT(11)   NOT NULL,
  `scan_time`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_lastscan_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────
--  SEED DATA: 3 Demo Students
-- ─────────────────────────────────────────────
INSERT INTO `students` (`name`, `roll_no`, `branch`, `rfid_uid`, `photo`) VALUES
  ('Aditya Sharma',   'CS101', 'Computer Science',       NULL, 'student1.jpg'),
  ('Priya Mehta',     'EC102', 'Electronics & Comm.',    NULL, 'student2.jpg'),
  ('Rahul Verma',     'ME103', 'Mechanical Engineering', NULL, 'student3.jpg');

-- ─────────────────────────────────────────────
--  Initial last_scan placeholder (optional)
--  Remove if you prefer empty state on first run
-- ─────────────────────────────────────────────
-- INSERT INTO `last_scan` (`student_id`) VALUES (1);
