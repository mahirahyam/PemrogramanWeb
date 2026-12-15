CREATE DATABASE IF NOT EXISTS tutorial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tutorial;

CREATE TABLE IF NOT EXISTS mahasiswa (
    nim VARCHAR(12) PRIMARY KEY,
    nama_lengkap VARCHAR(70) NOT NULL,
    no_hp VARCHAR(16) NOT NULL,
    tanggal_lahir DATE NOT NULL
);

-- Seluruh identitas di bawah merupakan contoh untuk praktikum.
INSERT INTO mahasiswa (nim, nama_lengkap, no_hp, tanggal_lahir) VALUES
('2609001', 'Aditya Pratama', '080000000001', '2011-01-06'),
('2609002', 'Aisyah Ramadhani', '080000000002', '2011-08-15'),
('2609003', 'Bagas Saputra', '080000000003', '2011-03-24'),
('2609004', 'Citra Lestari', '080000000004', '2011-10-05'),
('2609005', 'Daffa Kurniawan', '080000000005', '2011-05-14'),
('2609006', 'Dinda Maharani', '080000000006', '2011-12-23'),
('2609007', 'Fajar Hidayat', '080000000007', '2011-07-04'),
('2609008', 'Farah Aulia', '080000000008', '2011-02-13'),
('2609009', 'Gilang Permana', '080000000009', '2011-09-22'),
('2609010', 'Hana Putri', '080000000010', '2011-04-03'),
('2609011', 'Ilham Maulana', '080000000011', '2011-11-12'),
('2609012', 'Intan Permata', '080000000012', '2011-06-21'),
('2609013', 'Kirana Putri', '080000000013', '2011-01-02'),
('2609014', 'Luthfi Akbar', '080000000014', '2011-08-11'),
('2609015', 'Nabila Safitri', '080000000015', '2011-03-20'),
('2609016', 'Raka Wibowo', '080000000016', '2011-10-01'),
('2609017', 'Salsa Amalia', '080000000017', '2011-05-10'),
('2609018', 'Zahra Putri', '080000000018', '2011-12-19')
ON DUPLICATE KEY UPDATE nim = VALUES(nim);
