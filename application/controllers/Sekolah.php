<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekolah extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('peran') != 'admin_sekolah') {
            redirect('auth/admin_login');
        }
        $this->load->model('M_Absensi');
        $this->load->model('M_Izin');
        $this->load->model('M_Pengguna');
        $this->load->model('M_Sekolah');
    }

    public function dashboard() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $tanggal = date('Y-m-d');
        
        $data['laporan_hari_ini'] = $this->M_Absensi->get_laporan_harian($id_sekolah, $tanggal);
        $data['sesi_hari_ini'] = $this->M_Absensi->get_sesi_hari_ini($id_sekolah, $tanggal);
        $data['tren_kehadiran'] = $this->M_Absensi->get_tren_kehadiran_sekolah_7_hari($id_sekolah);
        $sekolah_info = $this->M_Sekolah->get_by_id($id_sekolah);
        
        // Total Pegawai
        $data['total_pegawai'] = $this->db->where('id_sekolah', $id_sekolah)
                                          ->where('peran', 'pegawai')
                                          ->where('status_aktif', 1)
                                          ->count_all_results('pengguna');
        
        // Hitung statistik
        $hadir = 0; $izin = 0; $sakit = 0; $alpa = 0; $pulang = 0;
        
        foreach ($data['laporan_hari_ini'] as $row) {
            $has_ci = false;
            $has_co = false;
            
            if (!empty($row->logs)) {
                foreach ($row->logs as $log) {
                    if ($log->jenis == 'ci') $has_ci = true;
                    if ($log->jenis == 'co') $has_co = true;
                }
            }

            if ($has_ci) {
                $hadir++;
                if ($has_co) $pulang++;
            } elseif (!empty($row->izin)) {
                if ($row->izin->jenis == 'sakit') {
                    $sakit++;
                } else {
                    $izin++;
                }
            } else {
                $alpa++;
            }
        }
        
        $data['stats'] = ['hadir' => $hadir, 'izin' => $izin, 'sakit' => $sakit, 'alpa' => $alpa];
        
        // Data Monitoring Card
        $persentase = ($data['total_pegawai'] > 0) ? round(($hadir / $data['total_pegawai']) * 100) : 0;
        $data['monitoring_item'] = (object) [
            'nama_sekolah' => $sekolah_info->nama_sekolah,
            'alamat' => $sekolah_info->alamat,
            'persentase' => $persentase,
            'hadir' => $hadir,
            'tidak_hadir' => $data['total_pegawai'] - $hadir,
            'pulang' => $pulang,
            'id_sekolah' => $id_sekolah
        ];
        
        $this->load->view('layout/header', ['title' => 'Dashboard Admin Sekolah']);
        $this->load->view('sekolah/dashboard', $data);
        $this->load->view('layout/footer');
    }

    // --- PENGGUNA ---
    public function pengguna() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $data['pengguna'] = $this->M_Pengguna->get_by_sekolah($id_sekolah);
        $this->load->view('layout/header', ['title' => 'Kelola Pengguna']);
        $this->load->view('sekolah/pengguna_list', $data);
        $this->load->view('layout/footer');
    }

    public function pengguna_tambah() {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[pengguna.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('peran', 'Peran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Tambah Pengguna']);
            $this->load->view('sekolah/pengguna_form');
            $this->load->view('layout/footer');
        } else {
            $data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password_hash' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'peran' => $this->input->post('peran'),
                'id_sekolah' => $this->session->userdata('id_sekolah'), // Force ID Sekolah
                'status_aktif' => 1
            ];
            $this->M_Pengguna->insert($data);
            $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
            redirect('sekolah/pengguna');
        }
    }

    public function pengguna_edit($id) {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $user = $this->M_Pengguna->get_by_id($id);

        // Security check: ensure user belongs to this school
        if (!$user || $user->id_sekolah != $id_sekolah) {
            $this->session->set_flashdata('error', 'Pengguna tidak ditemukan atau bukan dari sekolah ini.');
            redirect('sekolah/pengguna');
        }

        $data['user'] = $user;
        
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('peran', 'Peran', 'required');
        if ($this->input->post('username') != $user->username) {
            $this->form_validation->set_rules('username', 'Username', 'required|is_unique[pengguna.username]');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Edit Pengguna']);
            $this->load->view('sekolah/pengguna_form', $data);
            $this->load->view('layout/footer');
        } else {
             $update_data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'peran' => $this->input->post('peran'),
                'status_aktif' => $this->input->post('status_aktif')
            ];
            
            if ($this->input->post('password')) {
                $update_data['password_hash'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }

            $this->M_Pengguna->update($id, $update_data);
            $this->session->set_flashdata('success', 'Pengguna berhasil diupdate.');
            redirect('sekolah/pengguna');
        }
    }

    public function pengguna_hapus($id) {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $user = $this->M_Pengguna->get_by_id($id);

        if ($user && $user->id_sekolah == $id_sekolah) {
             $this->M_Pengguna->delete($id);
             $this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
        } else {
             $this->session->set_flashdata('error', 'Gagal menghapus pengguna.');
        }
        redirect('sekolah/pengguna');
    }

    // --- SESI ABSENSI ---
    public function sesi() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $data['sesi'] = $this->M_Absensi->get_sesi_by_sekolah($id_sekolah);
        $this->load->view('layout/header', ['title' => 'Kelola Sesi Absensi']);
        $this->load->view('sekolah/sesi_list', $data);
        $this->load->view('layout/footer');
    }

    public function sesi_tambah() {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('jam_mulai_ci', 'Jam Mulai Masuk', 'required');
        $this->form_validation->set_rules('jam_selesai_ci', 'Jam Selesai Masuk', 'required');
        $this->form_validation->set_rules('jam_mulai_co', 'Jam Mulai Pulang', 'required');
        $this->form_validation->set_rules('jam_selesai_co', 'Jam Selesai Pulang', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', ['title' => 'Buat Sesi Absensi']);
            $this->load->view('sekolah/sesi_form');
            $this->load->view('layout/footer');
        } else {
            $data = [
                'id_sekolah' => $this->session->userdata('id_sekolah'),
                'tanggal' => $this->input->post('tanggal'),
                'jam_mulai_ci' => $this->input->post('jam_mulai_ci'),
                'jam_selesai_ci' => $this->input->post('jam_selesai_ci'),
                'jam_mulai_co' => $this->input->post('jam_mulai_co'),
                'jam_selesai_co' => $this->input->post('jam_selesai_co'),
                'dibuat_oleh' => $this->session->userdata('id_pengguna')
            ];
            $this->M_Absensi->insert_sesi($data);
            $this->session->set_flashdata('success', 'Sesi berhasil dibuat.');
            redirect('sekolah/sesi');
        }
    }
    
    public function sesi_hapus($id) {
         $this->M_Absensi->delete_sesi($id);
         redirect('sekolah/sesi');
    }

    // --- IZIN ---
    public function izin() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $data['izin'] = $this->M_Izin->get_by_sekolah($id_sekolah);
        $this->load->view('layout/header', ['title' => 'Persetujuan Izin/Sakit']);
        $this->load->view('sekolah/izin_list', $data);
        $this->load->view('layout/footer');
    }

    public function izin_aksi($id, $status) {
        $data = [
            'status' => $status,
            'ditinjau_oleh' => $this->session->userdata('id_pengguna'),
            'ditinjau_pada' => date('Y-m-d H:i:s')
        ];
        $this->M_Izin->update($id, $data);
        $this->session->set_flashdata('success', 'Status izin diperbarui.');
        redirect('sekolah/izin');
    }
    
    public function validasi_lokasi() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $data['tanggal'] = $tanggal;
        $data['logs'] = $this->M_Absensi->get_log_luar_lokasi_by_sekolah($id_sekolah, $tanggal);
        $this->load->view('layout/header', ['title' => 'Validasi Absensi Luar Lokasi']);
        $this->load->view('sekolah/validasi_lokasi', $data);
        $this->load->view('layout/footer');
    }

    public function validasi_lokasi_aksi($id_log, $status) {
        if (!in_array($status, ['disetujui', 'ditolak'])) {
            redirect('sekolah/validasi_lokasi');
        }
        $id_sekolah = $this->session->userdata('id_sekolah');
        $log = $this->M_Absensi->get_log_by_id($id_log);
        if (!$log || $log->id_sekolah != $id_sekolah || $log->di_dalam_radius) {
            $this->session->set_flashdata('error', 'Data absensi tidak valid untuk divalidasi.');
            redirect('sekolah/validasi_lokasi');
        }
        $this->M_Absensi->update_validasi_lokasi($id_log, $status, $this->session->userdata('id_pengguna'));
        $this->session->set_flashdata('success', 'Status validasi lokasi diperbarui.');
        redirect('sekolah/validasi_lokasi?tanggal=' . date('Y-m-d', strtotime($log->waktu)));
    }
    
    // --- LAPORAN ---
    public function laporan() {
        $id_sekolah = $this->session->userdata('id_sekolah');

        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_selesai = $this->input->get('tgl_selesai');
        $tanggal_single = $this->input->get('tanggal');

        if (!$tgl_mulai && !$tgl_selesai) {
            if ($tanggal_single) {
                $tgl_mulai = $tanggal_single;
                $tgl_selesai = $tanggal_single;
            } else {
                $tgl_mulai = date('Y-m-d');
                $tgl_selesai = $tgl_mulai;
            }
        } elseif ($tgl_mulai && !$tgl_selesai) {
            $tgl_selesai = $tgl_mulai;
        } elseif (!$tgl_mulai && $tgl_selesai) {
            $tgl_mulai = $tgl_selesai;
        }

        if ($tgl_selesai < $tgl_mulai) {
            $tmp = $tgl_mulai;
            $tgl_mulai = $tgl_selesai;
            $tgl_selesai = $tmp;
        }

        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        if ($tgl_mulai == $tgl_selesai) {
            $data['mode'] = 'harian';
            $data['laporan'] = $this->M_Absensi->get_laporan_harian($id_sekolah, $tgl_mulai);
            $data['tanggal'] = $tgl_mulai;
            $data['sesi'] = $this->M_Absensi->get_sesi_hari_ini($id_sekolah, $tgl_mulai);
        } else {
            $data['mode'] = 'rentang';
            $laporan_range = [];
            $current = $tgl_mulai;
            while ($current <= $tgl_selesai) {
                $laporan_range[] = [
                    'tanggal' => $current,
                    'laporan' => $this->M_Absensi->get_laporan_harian($id_sekolah, $current),
                    'sesi' => $this->M_Absensi->get_sesi_hari_ini($id_sekolah, $current)
                ];
                $current = date('Y-m-d', strtotime($current . ' +1 day'));
            }
            $data['laporan_range'] = $laporan_range;
        }

        $this->load->view('layout/header', ['title' => 'Laporan Absensi']);
        $this->load->view('sekolah/laporan', $data);
        $this->load->view('layout/footer');
    }
}
