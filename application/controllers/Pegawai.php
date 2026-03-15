<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('peran') != 'pegawai') {
            redirect('auth/login');
        }
        $this->load->model('M_Absensi');
        $this->load->model('M_Izin');
        $this->load->model('M_Sekolah');
    }

    public function dashboard() {
        $id_sekolah = $this->session->userdata('id_sekolah');
        $tanggal = date('Y-m-d');
        
        $data['sesi'] = $this->M_Absensi->get_sesi_hari_ini($id_sekolah, $tanggal);
        $data['logs'] = $this->M_Absensi->cek_log_hari_ini($this->session->userdata('id_pengguna'), $tanggal);
        $data['sekolah'] = $this->M_Sekolah->get_by_id($id_sekolah);
        
        $this->load->view('layout/header', ['title' => 'Dashboard Pegawai']);
        $this->load->view('pegawai/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function absen() {
        $jenis = $this->input->post('jenis'); // 'ci' or 'co'
        $lat_user = $this->input->post('latitude');
        $lng_user = $this->input->post('longitude');
        
        if (!$lat_user || !$lng_user) {
            $this->session->set_flashdata('error', 'Gagal mengambil lokasi. Pastikan GPS aktif.');
            redirect('pegawai/dashboard');
        }

        $id_sekolah = $this->session->userdata('id_sekolah');
        $sekolah = $this->M_Sekolah->get_by_id($id_sekolah);
        $sesi = $this->M_Absensi->get_sesi_hari_ini($id_sekolah, date('Y-m-d'));

        if (!$sesi) {
            $this->session->set_flashdata('error', 'Tidak ada sesi absensi hari ini.');
            redirect('pegawai/dashboard');
        }

        $now = date('H:i:s');
        $jam_selesai_ci = ($sesi->jam_selesai_ci == '00:00:00') ? '23:59:59' : $sesi->jam_selesai_ci;
        $jam_selesai_co = ($sesi->jam_selesai_co == '00:00:00') ? '23:59:59' : $sesi->jam_selesai_co;
        
        if ($jenis == 'ci') {
            if (!$this->is_time_in_range($now, $sesi->jam_mulai_ci, $jam_selesai_ci)) {
                $this->session->set_flashdata('error', 'Waktu Check-in belum dibuka atau sudah lewat.');
                redirect('pegawai/dashboard');
            }
            // Cek sudah absen belum
            $logs = $this->M_Absensi->cek_log_hari_ini($this->session->userdata('id_pengguna'), date('Y-m-d'));
            foreach ($logs as $log) {
                if ($log->jenis == 'ci') {
                    $this->session->set_flashdata('error', 'Anda sudah melakukan Check-in hari ini.');
                    redirect('pegawai/dashboard');
                }
            }
        } else {
            if (!$this->is_time_in_range($now, $sesi->jam_mulai_co, $jam_selesai_co)) {
                $this->session->set_flashdata('error', 'Waktu Check-out belum dibuka atau sudah lewat.');
                redirect('pegawai/dashboard');
            }
             // Cek sudah absen belum
            $logs = $this->M_Absensi->cek_log_hari_ini($this->session->userdata('id_pengguna'), date('Y-m-d'));
            $has_ci = false;
            $has_co = false;
            foreach ($logs as $log) {
                if ($log->jenis == 'ci') $has_ci = true;
                if ($log->jenis == 'co') $has_co = true;
            }
            
            if (!$has_ci) {
                 $this->session->set_flashdata('error', 'Anda belum Check-in hari ini.');
                 redirect('pegawai/dashboard');
            }
            if ($has_co) {
                 $this->session->set_flashdata('error', 'Anda sudah melakukan Check-out hari ini.');
                 redirect('pegawai/dashboard');
            }
        }

        $jarak = $this->haversine($lat_user, $lng_user, $sekolah->latitude, $sekolah->longitude);
        $di_dalam = ($jarak <= $sekolah->radius_meter) ? 1 : 0;
        $validasi_lokasi = $di_dalam ? 'otomatis' : 'pending';

        if ($di_dalam == 0) {
             $this->session->set_flashdata('warning', 'Peringatan: Posisi Anda di luar radius lokasi sekolah (' . round($jarak) . 'm). Absensi dicatat dan menunggu validasi admin.');
        } else {
             $this->session->set_flashdata('success', 'Berhasil melakukan ' . ($jenis == 'ci' ? 'Check-in' : 'Check-out'));
        }

        $data_log = [
            'id_pengguna' => $this->session->userdata('id_pengguna'),
            'id_sekolah' => $id_sekolah,
            'id_sesi' => $sesi->id_sesi,
            'jenis' => $jenis,
            'waktu' => date('Y-m-d H:i:s'),
            'latitude' => $lat_user,
            'longitude' => $lng_user,
            'jarak_meter' => $jarak,
            'di_dalam_radius' => $di_dalam,
            'validasi_lokasi' => $validasi_lokasi,
            'validasi_oleh' => null,
            'validasi_pada' => null,
            'user_agent' => $this->input->user_agent(),
            'ip_address' => $this->input->ip_address()
        ];
        
        $this->M_Absensi->insert_log($data_log);
        redirect('pegawai/dashboard');
    }

    public function riwayat() {
        $id_pengguna = $this->session->userdata('id_pengguna');
        $data['riwayat'] = $this->M_Absensi->get_riwayat_pengguna($id_pengguna);
        
        $this->load->view('layout/header', ['title' => 'Riwayat Absensi']);
        $this->load->view('pegawai/riwayat', $data);
        $this->load->view('layout/footer');
    }

    public function izin() {
        $data['riwayat'] = $this->M_Izin->get_by_pengguna($this->session->userdata('id_pengguna'));
        $this->load->view('layout/header', ['title' => 'Pengajuan Izin/Sakit']);
        $this->load->view('pegawai/izin_form', $data);
        $this->load->view('layout/footer');
    }

    public function ajukan_izin() {
        $this->form_validation->set_rules('tgl_mulai', 'Tanggal Mulai', 'required');
        $this->form_validation->set_rules('tgl_selesai', 'Tanggal Selesai', 'required');
        $this->form_validation->set_rules('alasan', 'Alasan', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->izin();
        } else {
            $data = [
                'id_pengguna' => $this->session->userdata('id_pengguna'),
                'id_sekolah' => $this->session->userdata('id_sekolah'),
                'tgl_mulai' => $this->input->post('tgl_mulai'),
                'tgl_selesai' => $this->input->post('tgl_selesai'),
                'jenis' => $this->input->post('jenis'),
                'alasan' => $this->input->post('alasan'),
                'status' => 'pending'
            ];
            $this->M_Izin->insert($data);
            $this->session->set_flashdata('success', 'Pengajuan berhasil dikirim.');
            redirect('pegawai/izin');
        }
    }

    private function haversine($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earth_radius * $c;
    }

    private function is_time_in_range($now, $start, $end) {
        if ($start <= $end) {
            return $now >= $start && $now <= $end;
        }
        return $now >= $start || $now <= $end;
    }
}
