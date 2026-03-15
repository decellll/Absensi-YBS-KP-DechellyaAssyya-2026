-- Tabel Sekolah
CREATE TABLE sekolah (
    id_sekolah INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    radius_meter INT DEFAULT 100,
    status_aktif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pengguna
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    id_sekolah INT NULL,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    peran ENUM('super_admin', 'admin_sekolah', 'pegawai') NOT NULL,
    status_aktif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_sekolah) REFERENCES sekolah(id_sekolah) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabel Sesi Absensi
CREATE TABLE sesi_absensi (
    id_sesi INT AUTO_INCREMENT PRIMARY KEY,
    id_sekolah INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai_ci TIME NOT NULL,
    jam_selesai_ci TIME NOT NULL,
    jam_mulai_co TIME NOT NULL,
    jam_selesai_co TIME NOT NULL,
    dibuat_oleh INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_sekolah) REFERENCES sekolah(id_sekolah) ON DELETE CASCADE,
    FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Log Absensi
CREATE TABLE log_absensi (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    id_sekolah INT NOT NULL,
    id_sesi INT NULL, -- Bisa NULL jika check-in diluar sesi tapi sistem mengizinkan pencatatan (opsional), tapi sesuai requirement 'blokir jika sesi tutup', jadi mungkin NOT NULL
    jenis ENUM('ci', 'co') NOT NULL,
    waktu DATETIME NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    jarak_meter FLOAT NOT NULL,
    di_dalam_radius TINYINT(1) NOT NULL,
    validasi_lokasi ENUM('otomatis', 'pending', 'disetujui', 'ditolak') NOT NULL DEFAULT 'otomatis',
    validasi_oleh INT NULL,
    validasi_pada DATETIME NULL,
    user_agent VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
    FOREIGN KEY (id_sekolah) REFERENCES sekolah(id_sekolah) ON DELETE CASCADE,
    FOREIGN KEY (id_sesi) REFERENCES sesi_absensi(id_sesi) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pengajuan Izin
CREATE TABLE pengajuan_izin (
    id_izin INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    id_sekolah INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    jenis ENUM('izin', 'sakit') NOT NULL,
    alasan TEXT NOT NULL,
    lampiran_path VARCHAR(255) NULL,
    status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
    ditinjau_oleh INT NULL,
    ditinjau_pada DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
    FOREIGN KEY (id_sekolah) REFERENCES sekolah(id_sekolah) ON DELETE CASCADE,
    FOREIGN KEY (ditinjau_oleh) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
