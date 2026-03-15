# Absensi YBS - Sistem Absensi Berbasis Web

Sistem absensi pegawai berbasis web yang dibangun menggunakan CodeIgniter 3, MySQL, dan Bootstrap 5. Sistem ini mendukung validasi lokasi GPS (Geolokasi) dan memiliki 3 role pengguna.

## Fitur Utama

-   **3 Role Pengguna**: Super Admin (Yayasan), Admin Sekolah, dan Pegawai.
-   **Validasi GPS**: Check-in dan Check-out divalidasi menggunakan lokasi browser dan perhitungan jarak server-side (Haversine).
-   **Status Kehadiran**: Visualisasi warna status (Hijau, Kuning, Merah, Biru).
-   **Manajemen Sesi**: Admin sekolah dapat mengatur jam masuk dan pulang.
-   **Pengajuan Izin/Sakit**: Pegawai dapat mengajukan izin via sistem.
-   **Laporan**: Rekap kehadiran dan ekspor data.
-   **Responsive Mobile**: Tampilan UI ramah mobile untuk pegawai.

## Persyaratan Sistem

-   Web Server (Apache/Nginx)
-   PHP 7.4 atau lebih baru (Kompatibel dengan PHP 8.x)
-   MySQL Database

## Instalasi

1.  **Extract File**
    Pastikan folder project bernama `absen-ybs` dan simpan di dalam root direktori web server Anda (misal: `C:\xampp\htdocs\absen-ybs`).

2.  **Buat Database**
    Buat database baru di MySQL dengan nama `absensi_ybs` (atau nama lain yang Anda inginkan).

3.  **Import Database**
    Import file `database/skema.sql` terlebih dahulu, kemudian import `database/seed.sql` ke dalam database yang baru dibuat.

4.  **Konfigurasi Database**
    Buka file `application/config/database.php` dan sesuaikan konfigurasi database:
    ```php
    $db['default'] = array(
        'dsn'   => '',
        'hostname' => 'localhost',
        'username' => 'root', // Sesuaikan username database
        'password' => '',     // Sesuaikan password database
        'database' => 'absensi_ybs', // Sesuaikan nama database
        'dbdriver' => 'mysqli',
        // ...
    );
    ```

5.  **Konfigurasi Base URL**
    Buka file `application/config/config.php` dan pastikan base_url sesuai:
    ```php
    $config['base_url'] = 'http://localhost/absen-ybs/';
    ```

6.  **Akses Aplikasi**
    Buka browser dan akses: `http://localhost/absen-ybs/`

## Akun Login Default

Berikut adalah akun demo yang disediakan dalam `seed.sql`:

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `superadmin` | `123456` | Akses penuh seluruh sistem & sekolah |
| **Admin Sekolah** | `adminybs` | `123456` | Admin untuk "SMK YBS Jakarta" |
| **Pegawai** | `pegawai1` | `123456` | Budi Santoso |
| **Pegawai** | `pegawai2` | `123456` | Siti Aminah |

## Catatan Penting

-   **Lokasi GPS**: Default lokasi sekolah diset di Monas (Jakarta Pusat) dalam `seed.sql`. Anda dapat mengubahnya melalui akun Super Admin di menu "Data Sekolah".
-   **Izin Lokasi**: Browser akan meminta izin akses lokasi saat Pegawai melakukan Check-in/Check-out. Pastikan izin diberikan (Allow).
-   **HTTPS**: Untuk penggunaan produksi di HP, fitur Geolocation API modern membutuhkan koneksi HTTPS. Untuk localhost, HTTP biasa masih bisa berjalan.

## Struktur Folder

-   `application/` : Kode utama aplikasi (Controller, Model, View)
-   `assets/` : File statis (CSS, JS, Images)
-   `database/` : File SQL skema dan seed
-   `system/` : Core framework CodeIgniter
