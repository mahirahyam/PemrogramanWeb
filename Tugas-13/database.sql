CREATE DATABASE IF NOT EXISTS tugas13_portal CHARACTER SET utf8mb4;
USE tugas13_portal;

CREATE TABLE IF NOT EXISTS pengguna (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    level ENUM('admin', 'pegawai', 'pengurus') NOT NULL
);

INSERT INTO pengguna (nama, username, password_hash, level) VALUES
('Rani Wijaya', 'admin', '$2y$10$kr.oO6ONfXdkaMEZf40NXOzZFW/UBsQrTPTGc5raxkL.WRchdp1yq', 'admin'),
('Dimas Putra', 'pegawai', '$2y$10$wcc/aID1nCkqrqm1/M/lye.ouR3TdNYdZtNkQdEr7IlS9kP.qsd/i', 'pegawai'),
('Nadia Ayu', 'pengurus', '$2y$10$DHKmoVFm4A8VI1jbvJtJR.xXIhtpbHkH5FJUqxFkxhdZZu6c7QsUe', 'pengurus')
ON DUPLICATE KEY UPDATE username = VALUES(username);
