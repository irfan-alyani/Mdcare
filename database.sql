-- MEDCARE+ database schema
-- Import this file into MySQL after creating database medcare_db.

CREATE DATABASE IF NOT EXISTS medcare_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medcare_db;

CREATE TABLE IF NOT EXISTS doctors (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  specialty VARCHAR(150) NOT NULL,
  qualification VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  email VARCHAR(190) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS appointments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  age INT DEFAULT NULL,
  department VARCHAR(150) NOT NULL,
  doctor VARCHAR(150) NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time VARCHAR(40) NOT NULL,
  reason TEXT DEFAULT NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_appointments_created_at (created_at),
  INDEX idx_appointments_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(80) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Initial sample doctors (only inserted if the table is empty).
INSERT INTO doctors (name, specialty, qualification, phone, email)
SELECT * FROM (
  SELECT 'Dr. Ahmad Khan', 'Cardiology', 'MBBS, FCPS', '', ''
  UNION ALL SELECT 'Dr. Sarah Ali', 'General Medicine', 'MBBS', '', ''
  UNION ALL SELECT 'Dr. Usman Malik', 'Neurology', 'MBBS, FCPS', '', ''
  UNION ALL SELECT 'Dr. Aeysha Noor', 'Pediatrics', 'MBBS', '', ''
  UNION ALL SELECT 'Dr. Bilal Hussain', 'Orthopedics', 'MBBS, MS', '', ''
  UNION ALL SELECT 'Dr. Hina Fatima', 'Dermatology', 'MBBS, FCPS', '', ''
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM doctors LIMIT 1);
