-- Database: mvp_kandidat_db
CREATE DATABASE IF NOT EXISTS `mvp_kandidat_db`;
USE `mvp_kandidat_db`;

-- Drop existing tables to ensure foreign key and enum constraints are cleanly applied
DROP TABLE IF EXISTS `jadwal_interview`;
DROP TABLE IF EXISTS `kandidat`;

CREATE TABLE `kandidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int(11) NOT NULL DEFAULT 0,
  `pengalamanTahun` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1),
(6, 'Alya Rahmawati', 'Product Manager', 'Jakarta', 94, 4),
(7, 'Fajar Ramadhan', 'DevOps Engineer', 'Semarang', 89, 3),
(8, 'Gita Permata', 'Mobile Developer', 'Bandung', 87, 2),
(9, 'Hendra Wijaya', 'Cloud Architect', 'Jakarta', 96, 5),
(10, 'Indah Lestari', 'Technical Writer', 'Malang', 84, 2);

CREATE TABLE `jadwal_interview` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kandidat_id` int(11) NOT NULL,
  `pewawancara` varchar(100) NOT NULL,
  `tanggal` varchar(50) NOT NULL,
  `jam` varchar(20) NOT NULL,
  `ruangan` varchar(100) NOT NULL,
  `status` ENUM('Dijadwalkan', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Dijadwalkan',
  PRIMARY KEY (`id`),
  KEY `fk_jadwal_kandidat` (`kandidat_id`),
  CONSTRAINT `fk_jadwal_kandidat` FOREIGN KEY (`kandidat_id`) REFERENCES `kandidat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jadwal_interview` (`id`, `kandidat_id`, `pewawancara`, `tanggal`, `jam`, `ruangan`, `status`) VALUES
(1, 1, 'Budi Santoso', '2026-12-01', '09:00', 'Ruang Meeting A', 'Dijadwalkan'),
(2, 2, 'Dewi Lestari', '2026-12-01', '10:30', 'Ruang Kreatif', 'Dijadwalkan'),
(3, 3, 'Hendra Gunawan', '2026-12-02', '13:00', 'Online (Google Meet)', 'Dijadwalkan'),
(4, 4, 'Budi Santoso', '2026-12-02', '14:30', 'Ruang Meeting B', 'Selesai'),
(5, 5, 'Eko Prasetyo', '2026-12-03', '09:30', 'Ruang QA Lab', 'Dijadwalkan'),
(6, 6, 'Maya Safitri', '2026-12-03', '11:00', 'Executive Boardroom', 'Dijadwalkan'),
(7, 7, 'Budi Santoso', '2026-12-04', '10:00', 'Online (Zoom Meeting)', 'Selesai'),
(8, 8, 'Dewi Lestari', '2026-12-04', '13:30', 'Ruang Meeting A', 'Dijadwalkan'),
(9, 9, 'Maya Safitri', '2026-12-05', '14:00', 'Ruang VIP 1', 'Dibatalkan'),
(10, 10, 'Hendra Gunawan', '2026-12-05', '15:30', 'Ruang Kolaborasi', 'Dijadwalkan');
