<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('peran') != 'super_admin') {
            redirect('auth/super_login');
        }
        $this->load->model('M_Sekolah');
        $this->load->model('M_Pengguna');
        $this->load->model('M_Absensi');
    }

    public function dashboard() {
        $data['total_sekolah'] = count($this->M_Sekolah->get_all());
        $data['total_pengguna'] = count($this->M_Pengguna->get_all());
        
        // Monitoring Kehadiran
        $tanggal = date('Y-m-d');
        $data['monitoring'] = $this->M_Absensi->get_monitoring_harian($tanggal);
        $data['tren_kehadiran'] = $this->M_Absensi->get_tren_kehadiran_7_hari();
        $data['rekap_izin_sakit'] = $this->M_Absensi->get_rekap_izin_sakit_hari_ini($tanggal);
        
        $this->load->view('layout/header', ['title' => 'Dashboard Super Admin']);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function ajax_monitoring_detail() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $id_sekolah = $this->input->post('id_sekolah');
        $status = $this->input->post('status'); // 'hadir' or 'tidak_hadir'
        $tanggal = date('Y-m-d');

        $data_pegawai = $this->M_Absensi->get_detail_kehadiran($id_sekolah, $tanggal, $status);
        
        if (empty($data_pegawai)) {
            echo '<div class="text-center py-4 text-muted"><i class="bi bi-person-x fs-1 d-block mb-2 opacity-50"></i><small>Tidak ada data pegawai.</small></div>';
        } else {
            echo '<div class="list-group list-group-flush">';
            foreach ($data_pegawai as $p) {
                // Inisial Nama
                $initial = $p['nama'] ? strtoupper(substr($p['nama'], 0, 1)) : '?';
                
                echo '<div class="list-group-item px-4 py-3 border-0 border-bottom d-flex align-items-center justify-content-between">';
                
                // Kolom Kiri: Avatar & Nama
                echo '<div class="d-flex align-items-center">';
                echo '<div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-secondary border shadow-sm" style="width:40px;height:40px;min-width:40px;">' . $initial . '</div>';
                echo '<div>';
                echo '<h6 class="mb-0 fw-bold text-dark" style="font-size:0.95rem;">' . htmlspecialchars($p['nama']) . '</h6>';
                echo '</div>';
                echo '</div>';
                
                // Kolom Kanan: Badge Status
                echo '<div>';
                
                // Tampilkan alasan jika status tidak hadir
                if ($status == 'tidak_hadir') {
                    $badgeClass = 'bg-secondary';
                    if ($p['alasan'] == 'Izin') $badgeClass = 'bg-info text-dark';
                    if ($p['alasan'] == 'Sakit') $badgeClass = 'bg-warning text-dark';
                    if ($p['alasan'] == 'Alpa') $badgeClass = 'bg-danger';
                    
                    echo '<span class="badge ' . $badgeClass . ' rounded-pill px-3 py-2" style="font-weight: 600;">' . $p['alasan'] . '</span>';
                } elseif ($status == 'hadir') {
                    // Badge untuk Hadir (Sedang Bekerja / Sudah Pulang / Hadir Tanpa Keterangan Pulang)
                    $badgeClass = 'bg-success';
                    if ($p['alasan'] == 'Sudah Pulang') $badgeClass = 'bg-secondary';
                    if ($p['alasan'] == 'Hadir Tanpa Keterangan Pulang') $badgeClass = 'bg-warning text-dark';
                    
                    echo '<span class="badge ' . $badgeClass . ' rounded-pill px-3 py-2" style="font-weight: 600;">' . $p['alasan'] . '</span>';
                }
                echo '</div>'; // End Kolom Kanan
                
                echo '</div>'; // End Item
            }
            echo '</div>';
        }
    }

    // --- SEKOLAH ---
    public function sekolah() {
        $data['sekolah'] = $this->M_Sekolah->get_all();
        $this->load->view('layout/header', ['title' => 'Kelola Sekolah']);
        $this->load->view('admin/sekolah_list', $data);
        $this->load->view('layout/footer');
    }

    public function sekolah_tambah() {
        // Fix: Handle comma as decimal separator for manual input and remove invalid chars
        if ($this->input->post('latitude')) {
            $lat = $this->input->post('latitude');
            $lat = str_replace(',', '.', $lat); // Ganti koma dengan titik
            $lat = preg_replace('/[^0-9\.\-]/', '', $lat); // Hapus karakter selain angka, titik, minus
            $_POST['latitude'] = $lat;
        }
        if ($this->input->post('longitude')) {
            $lng = $this->input->post('longitude');
            $lng = str_replace(',', '.', $lng);
            $lng = preg_replace('/[^0-9\.\-]/', '', $lng);
            $_POST['longitude'] = $lng;
        }

        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'trim|required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
        $this->form_validation->set_rules('latitude', 'Latitude', 'trim|required|numeric');
        $this->form_validation->set_rules('longitude', 'Longitude', 'trim|required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Tambah Sekolah']);
            $this->load->view('admin/sekolah_form');
            $this->load->view('layout/footer');
        } else {
            $data = [
                'nama_sekolah' => $this->input->post('nama_sekolah'),
                'alamat' => $this->input->post('alamat'),
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude'),
                'radius_meter' => $this->input->post('radius_meter') ?: 100,
                'status_aktif' => 1
            ];
            $this->M_Sekolah->insert($data);
            $this->session->set_flashdata('success', 'Sekolah berhasil ditambahkan.');
            redirect('admin/sekolah');
        }
    }

    public function sekolah_edit($id) {
        $data['sekolah'] = $this->M_Sekolah->get_by_id($id);
        
        // Fix: Handle comma as decimal separator for manual input
        if ($this->input->post('latitude')) {
            $lat = $this->input->post('latitude');
            $lat = str_replace(',', '.', $lat);
            $lat = preg_replace('/[^0-9\.\-]/', '', $lat);
            $_POST['latitude'] = $lat;
        }
        if ($this->input->post('longitude')) {
            $lng = $this->input->post('longitude');
            $lng = str_replace(',', '.', $lng);
            $lng = preg_replace('/[^0-9\.\-]/', '', $lng);
            $_POST['longitude'] = $lng;
        }
        
        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'trim|required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
        $this->form_validation->set_rules('latitude', 'Latitude', 'trim|required|numeric');
        $this->form_validation->set_rules('longitude', 'Longitude', 'trim|required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Edit Sekolah']);
            $this->load->view('admin/sekolah_form', $data);
            $this->load->view('layout/footer');
        } else {
             $update_data = [
                'nama_sekolah' => $this->input->post('nama_sekolah'),
                'alamat' => $this->input->post('alamat'),
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude'),
                'radius_meter' => $this->input->post('radius_meter'),
                'status_aktif' => $this->input->post('status_aktif')
            ];
            $this->M_Sekolah->update($id, $update_data);
            $this->session->set_flashdata('success', 'Sekolah berhasil diupdate.');
            redirect('admin/sekolah');
        }
    }

    public function sekolah_hapus($id) {
        $this->M_Sekolah->delete($id);
        $this->session->set_flashdata('success', 'Sekolah berhasil dihapus.');
        redirect('admin/sekolah');
    }

    // --- PENGGUNA ---
    public function pengguna() {
        $data['pengguna'] = $this->M_Pengguna->get_all();
        $this->load->view('layout/header', ['title' => 'Kelola Pengguna']);
        $this->load->view('admin/pengguna_list', $data);
        $this->load->view('layout/footer');
    }

    public function pengguna_tambah() {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[pengguna.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('peran', 'Peran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['sekolah'] = $this->M_Sekolah->get_all();
            $this->load->view('layout/header', ['title' => 'Tambah Pengguna']);
            $this->load->view('admin/pengguna_form', $data);
            $this->load->view('layout/footer');
        } else {
            $data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password_hash' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'peran' => $this->input->post('peran'),
                'id_sekolah' => $this->input->post('id_sekolah') ?: NULL,
                'status_aktif' => 1
            ];
            $this->M_Pengguna->insert($data);
            $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
            redirect('admin/pengguna');
        }
    }
    
    public function pengguna_edit($id) {
        $data['user'] = $this->M_Pengguna->get_by_id($id);
        $data['sekolah'] = $this->M_Sekolah->get_all();
        
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('peran', 'Peran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Edit Pengguna']);
            $this->load->view('admin/pengguna_form', $data);
            $this->load->view('layout/footer');
        } else {
            $update_data = [
                'nama' => $this->input->post('nama'),
                'peran' => $this->input->post('peran'),
                'id_sekolah' => $this->input->post('id_sekolah') ?: NULL,
                'status_aktif' => $this->input->post('status_aktif')
            ];
            if ($this->input->post('password')) {
                $update_data['password_hash'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }
            $this->M_Pengguna->update($id, $update_data);
            $this->session->set_flashdata('success', 'Pengguna berhasil diupdate.');
            redirect('admin/pengguna');
        }
    }
    
    public function pengguna_hapus($id) {
         // Cek apakah pengguna terkait dengan data lain (misal: sesi absensi)
         $this->load->model('M_Absensi');
         
         // Kita cek manual apakah ID ini dipakai di tabel sesi_absensi sebagai pembuat
         $is_used_in_sesi = $this->db->where('dibuat_oleh', $id)->count_all_results('sesi_absensi');
         
         if ($is_used_in_sesi > 0) {
             // Jika terkait data lain, jangan hapus fisik, tapi non-aktifkan saja
             $this->M_Pengguna->update($id, ['status_aktif' => 0]);
             $this->session->set_flashdata('warning', 'Pengguna tidak dapat dihapus permanen karena memiliki riwayat pembuatan sesi. Pengguna telah dinonaktifkan.');
         } else {
             // Jika aman, hapus fisik
             $this->M_Pengguna->delete($id);
             $this->session->set_flashdata('success', 'Pengguna berhasil dihapus permanen.');
         }
         
         redirect('admin/pengguna');
    }

    // --- SESI ABSENSI (Super Admin) ---
    public function sesi() {
        $this->load->model('M_Absensi');
        $data['sesi'] = $this->M_Absensi->get_all_sesi_gabungan();
        $this->load->view('layout/header', ['title' => 'Kelola Sesi Absensi']);
        $this->load->view('admin/sesi_list', $data);
        $this->load->view('layout/footer');
    }

    public function sesi_tambah() {
        $this->form_validation->set_rules('id_sekolah', 'Sekolah', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('jam_mulai_ci', 'Jam Mulai Masuk', 'required');
        $this->form_validation->set_rules('jam_selesai_ci', 'Jam Selesai Masuk', 'required');
        $this->form_validation->set_rules('jam_mulai_co', 'Jam Mulai Pulang', 'required');
        $this->form_validation->set_rules('jam_selesai_co', 'Jam Selesai Pulang', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['sekolah_list'] = $this->M_Sekolah->get_all();
            $this->load->view('layout/header', ['title' => 'Buat Sesi Absensi']);
            $this->load->view('admin/sesi_form', $data);
            $this->load->view('layout/footer');
        } else {
             $data = [
                'id_sekolah' => $this->input->post('id_sekolah'),
                'tanggal' => $this->input->post('tanggal'),
                'jam_mulai_ci' => $this->input->post('jam_mulai_ci'),
                'jam_selesai_ci' => $this->input->post('jam_selesai_ci'),
                'jam_mulai_co' => $this->input->post('jam_mulai_co'),
                'jam_selesai_co' => $this->input->post('jam_selesai_co'),
                'dibuat_oleh' => $this->session->userdata('id_pengguna')
            ];
            $this->load->model('M_Absensi');
            $this->M_Absensi->insert_sesi($data);
            $this->session->set_flashdata('success', 'Sesi berhasil dibuat.');
            redirect('admin/sesi');
        }
    }
    
    public function sesi_edit($id) {
        $this->load->model('M_Absensi');
        $data['sesi'] = $this->M_Absensi->get_sesi_by_id($id);
        
        if (!$data['sesi']) {
            redirect('admin/sesi');
        }

        $this->form_validation->set_rules('id_sekolah', 'Sekolah', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('jam_mulai_ci', 'Jam Mulai Masuk', 'required');
        $this->form_validation->set_rules('jam_selesai_ci', 'Jam Selesai Masuk', 'required');
        $this->form_validation->set_rules('jam_mulai_co', 'Jam Mulai Pulang', 'required');
        $this->form_validation->set_rules('jam_selesai_co', 'Jam Selesai Pulang', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['sekolah_list'] = $this->M_Sekolah->get_all();
            $this->load->view('layout/header', ['title' => 'Edit Sesi Absensi']);
            $this->load->view('admin/sesi_form', $data);
            $this->load->view('layout/footer');
        } else {
             $update_data = [
                'id_sekolah' => $this->input->post('id_sekolah'),
                'tanggal' => $this->input->post('tanggal'),
                'jam_mulai_ci' => $this->input->post('jam_mulai_ci'),
                'jam_selesai_ci' => $this->input->post('jam_selesai_ci'),
                'jam_mulai_co' => $this->input->post('jam_mulai_co'),
                'jam_selesai_co' => $this->input->post('jam_selesai_co')
            ];
            $this->M_Absensi->update_sesi($id, $update_data);
            $this->session->set_flashdata('success', 'Sesi berhasil diupdate.');
            redirect('admin/sesi');
        }
    }

    public function sesi_hapus($id_sesi) {
         $this->load->model('M_Absensi');
         $this->M_Absensi->delete_sesi($id_sesi);
         $this->session->set_flashdata('success', 'Sesi berhasil dihapus.');
         redirect('admin/sesi');
    }

    // --- LAPORAN GABUNGAN ---
    public function laporan() {
        $this->load->model('M_Absensi');
        
        $filter_sekolah = $this->input->get('id_sekolah');
        $filter_tanggal_mulai = $this->input->get('tanggal_mulai') ?: date('Y-m-01');
        $filter_tanggal_akhir = $this->input->get('tanggal_akhir') ?: date('Y-m-d');
        
        $data['sekolah_list'] = $this->M_Sekolah->get_all();
        $data['logs'] = $this->M_Absensi->get_laporan_gabungan($filter_tanggal_mulai, $filter_tanggal_akhir, $filter_sekolah);
        
        $this->load->view('layout/header', ['title' => 'Laporan Gabungan']);
        $this->load->view('admin/laporan_gabungan', $data);
        $this->load->view('layout/footer');
    }
    
    public function export_laporan() {
        $this->load->model('M_Absensi');
        
        $filter_sekolah = $this->input->get('id_sekolah');
        $filter_tanggal_mulai = $this->input->get('tanggal_mulai') ?: date('Y-m-01');
        $filter_tanggal_akhir = $this->input->get('tanggal_akhir') ?: date('Y-m-d');
        $format = $this->input->get('format') ?: 'csv';
        $filename_base = 'laporan_gabungan_' . date('Y-m-d');

        if ($filter_sekolah) {
            $sekolah_data = $this->M_Sekolah->get_by_id($filter_sekolah);
            $sekolah_list = $sekolah_data ? [$sekolah_data] : [];
        } else {
            $sekolah_list = $this->M_Sekolah->get_all();
        }

        $header = ['Tanggal', 'Sekolah', 'Nama Pegawai', 'Username', 'Check-In', 'Check-Out', 'Status Akhir'];
        $rows = [];

        $current = $filter_tanggal_mulai;
        while ($current <= $filter_tanggal_akhir) {
            foreach ($sekolah_list as $s) {
                $laporan = $this->M_Absensi->get_laporan_harian($s->id_sekolah, $current);
                $sesi = $this->M_Absensi->get_sesi_hari_ini($s->id_sekolah, $current);
                $jam_selesai_co = $sesi ? $sesi->jam_selesai_co : '23:59:59';

                foreach ($laporan as $row) {
                    $ci_log = null;
                    $co_log = null;
                    foreach ($row->logs as $log) {
                        if ($log->jenis == 'ci') {
                            $ci_log = $log;
                        }
                        if ($log->jenis == 'co') {
                            $co_log = $log;
                        }
                    }

                    $status_text = 'Alpha / Tidak Lengkap';

                    if (!empty($row->izin)) {
                        $status_text = 'Izin/Sakit';
                    } elseif ($ci_log && $co_log) {
                        if ($ci_log->di_dalam_radius && $co_log->di_dalam_radius) {
                            $status_text = 'Hadir Lengkap';
                        } else {
                            $status_text = 'Hadir (Luar Lokasi)';
                        }
                    } elseif ($ci_log && !$co_log) {
                        $is_late = false;
                        $today = date('Y-m-d');
                        if ($current < $today) {
                            $is_late = true;
                        } elseif ($current == $today) {
                            $current_time = date('H:i:s');
                            if ($current_time > $jam_selesai_co) {
                                $is_late = true;
                            }
                        }

                        if ($is_late) {
                            $status_text = 'Hadir Tanpa Keterangan Pulang';
                        } else {
                            $status_text = 'Sedang Bekerja';
                        }
                    } elseif ($co_log && !$ci_log) {
                        $status_text = 'Data Tidak Valid (Hanya CO)';
                    }

                    $ci_text = '-';
                    if ($ci_log) {
                        $radius_label = $ci_log->di_dalam_radius ? 'Dalam Radius' : 'Luar Radius';
                        $ci_text = date('H:i', strtotime($ci_log->waktu)) . ' (' . $radius_label . ')';
                    }

                    $co_text = '-';
                    if ($co_log) {
                        $radius_label = $co_log->di_dalam_radius ? 'Dalam Radius' : 'Luar Radius';
                        $co_text = date('H:i', strtotime($co_log->waktu)) . ' (' . $radius_label . ')';
                    }

                    $rows[] = [
                        $current,
                        $s->nama_sekolah,
                        $row->pegawai->nama,
                        $row->pegawai->username,
                        $ci_text,
                        $co_text,
                        $status_text
                    ];
                }
            }
            $current = date('Y-m-d', strtotime($current . ' +1 day'));
        }

        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="' . $filename_base . '.xls"');

            $fp = fopen('php://output', 'w');
            fputcsv($fp, $header);
            foreach ($rows as $row) {
                fputcsv($fp, $row);
            }
            fclose($fp);
            return;
        }

        if ($format === 'pdf') {
            header('Content-Type: text/html; charset=utf-8');
            echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Laporan Gabungan</title>';
            echo '<style>body{font-family:Arial,Helvetica,sans-serif;font-size:12px;}table{border-collapse:collapse;width:100%;}th,td{border:1px solid #ccc;padding:6px 8px;text-align:left;}th{background:#f8f9fa;}caption{margin-bottom:10px;font-weight:bold;}</style>';
            echo '</head><body>';
            echo '<h3>Laporan Gabungan Absensi</h3>';
            echo '<p>Periode: ' . htmlspecialchars($filter_tanggal_mulai) . ' s/d ' . htmlspecialchars($filter_tanggal_akhir) . '</p>';
            echo '<table><thead><tr>';
            foreach ($header as $h) {
                echo '<th>' . htmlspecialchars($h) . '</th>';
            }
            echo '</tr></thead><tbody>';
            foreach ($rows as $row) {
                echo '<tr>';
                foreach ($row as $col) {
                    echo '<td>' . htmlspecialchars($col) . '</td>';
                }
                echo '</tr>';
            }
            echo '</tbody></table>';
            echo '<script>window.print();</script>';
            echo '</body></html>';
            return;
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename_base . '.csv"');

        $fp = fopen('php://output', 'w');
        fputcsv($fp, $header);
        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);
    }
}
