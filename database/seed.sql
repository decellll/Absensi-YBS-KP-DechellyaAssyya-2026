-- Seed Sekolah
INSERT INTO sekolah (id_sekolah, nama_sekolah, alamat, latitude, longitude, radius_meter, status_aktif) VALUES
(1, 'SMK YBS Jakarta', 'Jl. Medan Merdeka Barat No. 12, Gambir, Jakarta Pusat', -6.1753924, 106.8271528, 200, 1);

-- Seed Pengguna (Password: 123456)
INSERT INTO pengguna (nama, username, password_hash, peran, id_sekolah, status_aktif) VALUES
('Super Administrator', 'superadmin', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'super_admin', NULL, 1),
('Admin SMK YBS', 'adminybs', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'admin_sekolah', 1, 1),
('Budi Santoso', 'pegawai1', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, 1),
('Siti Aminah', 'pegawai2', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, 1),
('Rudi Hermawan', 'pegawai3', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, 1);

-- Seed Sesi Absensi (Hari ini)
-- Asumsi user menjalankan ini hari ini. Kita buat sesi jam 07:00 - 17:00
INSERT INTO sesi_absensi (id_sekolah, tanggal, jam_mulai_ci, jam_selesai_ci, jam_mulai_co, jam_selesai_co, dibuat_oleh) VALUES
(1, CURRENT_DATE(), '06:00:00', '10:00:00', '16:00:00', '23:59:00', 2);
