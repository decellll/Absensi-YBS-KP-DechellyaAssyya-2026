<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Absensi extends CI_Model {

    public function get_sesi_hari_ini($id_sekolah, $tanggal) {
        return $this->db->get_where('sesi_absensi', [
            'id_sekolah' => $id_sekolah, 
            'tanggal' => $tanggal
        ])->row();
    }

    public function get_tren_kehadiran_7_hari() {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            
            $this->db->select('count(distinct log_absensi.id_pengguna) as jumlah', FALSE);
            $this->db->from('log_absensi');
            $this->db->where('DATE(log_absensi.waktu)', $tanggal);
            $this->db->where('log_absensi.jenis', 'ci');
            $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
            $this->db->where('pengguna.peran', 'pegawai'); // Hanya pegawai
            $this->db->group_start();
            $this->db->where('log_absensi.di_dalam_radius', 1);
            $this->db->or_where('log_absensi.validasi_lokasi', 'disetujui');
            $this->db->group_end();
            $jumlah = $this->db->get()->row()->jumlah;

            $data[] = [
                'tanggal' => date('d M', strtotime($tanggal)),
                'jumlah' => $jumlah
            ];
        }
        return $data;
    }

    public function get_tren_kehadiran_sekolah_7_hari($id_sekolah) {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            
            $this->db->select('count(distinct log_absensi.id_pengguna) as jumlah', FALSE);
            $this->db->from('log_absensi');
            $this->db->where('log_absensi.id_sekolah', $id_sekolah);
            $this->db->where('DATE(log_absensi.waktu)', $tanggal);
            $this->db->where('log_absensi.jenis', 'ci');
            $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
            $this->db->where('pengguna.peran', 'pegawai');
            $this->db->group_start();
            $this->db->where('log_absensi.di_dalam_radius', 1);
            $this->db->or_where('log_absensi.validasi_lokasi', 'disetujui');
            $this->db->group_end();
            $jumlah = $this->db->get()->row()->jumlah;

            $data[] = [
                'tanggal' => date('d M', strtotime($tanggal)),
                'jumlah' => $jumlah
            ];
        }
        return $data;
    }

    public function get_rekap_izin_sakit_hari_ini($tanggal) {
        $this->db->select('jenis, count(*) as jumlah');
        $this->db->from('pengajuan_izin');
        $this->db->where('status', 'disetujui');
        $this->db->where('tgl_mulai <=', $tanggal);
        $this->db->where('tgl_selesai >=', $tanggal);
        $this->db->group_by('jenis');
        $query = $this->db->get()->result();

        $rekap = ['izin' => 0, 'sakit' => 0];
        foreach ($query as $row) {
            if (isset($rekap[$row->jenis])) {
                $rekap[$row->jenis] = $row->jumlah;
            }
        }
        return (object) $rekap;
    }

    public function get_monitoring_harian($tanggal) {
        $sekolah = $this->db->get('sekolah')->result();
        $monitoring = [];

        foreach ($sekolah as $s) {
            // Total Pegawai
            $total_pegawai = $this->db->where('id_sekolah', $s->id_sekolah)
                                      ->where('peran', 'pegawai')
                                      ->where('status_aktif', 1)
                                      ->count_all_results('pengguna');

            // Hadir (Check-in hari ini)
            // Menggunakan subquery atau join untuk efisiensi
            // Hitung pengguna yang memiliki log 'ci' pada tanggal tersebut
            $this->db->select('count(distinct log_absensi.id_pengguna) as hadir');
            $this->db->from('log_absensi');
            $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
            $this->db->where('log_absensi.id_sekolah', $s->id_sekolah);
            $this->db->where('DATE(log_absensi.waktu)', $tanggal);
            $this->db->where('log_absensi.jenis', 'ci');
            $this->db->where('pengguna.peran', 'pegawai'); // Pastikan hanya pegawai
            $this->db->group_start();
            $this->db->where('log_absensi.di_dalam_radius', 1);
            $this->db->or_where('log_absensi.validasi_lokasi', 'disetujui');
            $this->db->group_end();
            $hadir = $this->db->get()->row()->hadir;

            // Pulang (Check-out hari ini)
            $this->db->select('count(distinct log_absensi.id_pengguna) as pulang');
            $this->db->from('log_absensi');
            $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
            $this->db->where('log_absensi.id_sekolah', $s->id_sekolah);
            $this->db->where('DATE(log_absensi.waktu)', $tanggal);
            $this->db->where('log_absensi.jenis', 'co');
            $this->db->where('pengguna.peran', 'pegawai');
            $this->db->group_start();
            $this->db->where('log_absensi.di_dalam_radius', 1);
            $this->db->or_where('log_absensi.validasi_lokasi', 'disetujui');
            $this->db->group_end();
            $pulang = $this->db->get()->row()->pulang;

            $monitoring[] = (object) [
                'id_sekolah' => $s->id_sekolah,
                'nama_sekolah' => $s->nama_sekolah,
                'alamat' => $s->alamat,
                'total_pegawai' => $total_pegawai,
                'hadir' => $hadir,
                'pulang' => $pulang,
                'tidak_hadir' => $total_pegawai - $hadir,
                'persentase' => ($total_pegawai > 0) ? round(($hadir / $total_pegawai) * 100, 1) : 0
            ];
        }
        return $monitoring;
    }

    public function get_detail_kehadiran($id_sekolah, $tanggal, $status) {
        // Ambil semua pegawai aktif
        $pegawai = $this->db->select('id_pengguna, nama')
                            ->where('id_sekolah', $id_sekolah)
                            ->where('peran', 'pegawai')
                            ->where('status_aktif', 1)
                            ->get('pengguna')
                            ->result();

        $this->db->select('distinct(id_pengguna)');
        $this->db->where('id_sekolah', $id_sekolah);
        $this->db->where('DATE(waktu)', $tanggal);
        $this->db->where('jenis', 'ci');
        $this->db->group_start();
        $this->db->where('di_dalam_radius', 1);
        $this->db->or_where('validasi_lokasi', 'disetujui');
        $this->db->group_end();
        $hadir_ids_obj = $this->db->get('log_absensi')->result();
        
        $hadir_ids = [];
        foreach ($hadir_ids_obj as $row) {
            $hadir_ids[] = $row->id_pengguna;
        }

        $this->db->select('distinct(id_pengguna)');
        $this->db->where('id_sekolah', $id_sekolah);
        $this->db->where('DATE(waktu)', $tanggal);
        $this->db->where('jenis', 'co');
        $this->db->group_start();
        $this->db->where('di_dalam_radius', 1);
        $this->db->or_where('validasi_lokasi', 'disetujui');
        $this->db->group_end();
        $pulang_ids_obj = $this->db->get('log_absensi')->result();
        
        $pulang_ids = [];
        foreach ($pulang_ids_obj as $row) {
            $pulang_ids[] = $row->id_pengguna;
        }

        // Ambil data izin/sakit yang aktif pada tanggal ini
        $this->db->select('id_pengguna, jenis');
        $this->db->from('pengajuan_izin');
        $this->db->where('status', 'disetujui');
        $this->db->where('tgl_mulai <=', $tanggal);
        $this->db->where('tgl_selesai >=', $tanggal);
        $izin_sakit_obj = $this->db->get()->result();
        
        $izin_map = [];
        foreach ($izin_sakit_obj as $row) {
            $izin_map[$row->id_pengguna] = $row->jenis; // 'izin' or 'sakit'
        }

        // Cek sesi hari ini untuk logika 'Hadir Tanpa Keterangan Pulang'
        $sesi = $this->get_sesi_hari_ini($id_sekolah, $tanggal);
        $jam_selesai_co = $sesi ? $sesi->jam_selesai_co : '23:59:59';
        $current_time = date('H:i:s');
        $is_late = ($current_time > $jam_selesai_co);

        $results = [];
        foreach ($pegawai as $p) {
            $is_hadir = in_array($p->id_pengguna, $hadir_ids);
            
            if ($status == 'hadir' && $is_hadir) {
                $is_pulang = in_array($p->id_pengguna, $pulang_ids);
                
                $alasan = 'Sedang Bekerja';
                if ($is_pulang) {
                    $alasan = 'Sudah Pulang';
                } elseif ($is_late) {
                    $alasan = 'Hadir Tanpa Keterangan Pulang';
                }

                $results[] = [
                    'nama' => $p->nama,
                    'alasan' => $alasan
                ];
            } elseif ($status == 'tidak_hadir' && !$is_hadir) {
                $alasan = isset($izin_map[$p->id_pengguna]) ? ucfirst($izin_map[$p->id_pengguna]) : 'Alpa';
                $results[] = [
                    'nama' => $p->nama,
                    'alasan' => $alasan
                ];
            }
        }
        
        return $results;
    }

    public function get_laporan_gabungan($tgl_mulai, $tgl_akhir, $id_sekolah = null) {
        $this->db->select('log_absensi.*, pengguna.nama, pengguna.username, sekolah.nama_sekolah');
        $this->db->from('log_absensi');
        $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
        $this->db->join('sekolah', 'log_absensi.id_sekolah = sekolah.id_sekolah');
        
        if ($id_sekolah) {
            $this->db->where('log_absensi.id_sekolah', $id_sekolah);
        }
        $this->db->where('DATE(waktu) >=', $tgl_mulai);
        $this->db->where('DATE(waktu) <=', $tgl_akhir);
        $this->db->order_by('waktu', 'DESC');
        
        return $this->db->get()->result();
    }

    public function get_sesi_by_sekolah($id_sekolah) {
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get_where('sesi_absensi', ['id_sekolah' => $id_sekolah])->result();
    }

    public function get_all_sesi_gabungan() {
        $this->db->select('sesi_absensi.*, sekolah.nama_sekolah');
        $this->db->from('sesi_absensi');
        $this->db->join('sekolah', 'sesi_absensi.id_sekolah = sekolah.id_sekolah');
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result();
    }
    
    public function get_sesi_by_id($id) {
        return $this->db->get_where('sesi_absensi', ['id_sesi' => $id])->row();
    }

    public function insert_sesi($data) {
        return $this->db->insert('sesi_absensi', $data);
    }

    // Alias untuk insert_sesi (mengatasi error undefined method tambah_sesi)
    public function tambah_sesi($data) {
        return $this->insert_sesi($data);
    }
    
    public function update_sesi($id, $data) {
        $this->db->where('id_sesi', $id);
        return $this->db->update('sesi_absensi', $data);
    }
    
    public function delete_sesi($id) {
        $this->db->where('id_sesi', $id);
        return $this->db->delete('sesi_absensi');
    }

    public function cek_log_hari_ini($id_pengguna, $tanggal) {
        $this->db->where('id_pengguna', $id_pengguna);
        $this->db->where('DATE(waktu)', $tanggal);
        return $this->db->get('log_absensi')->result();
    }

    public function get_log_hari_ini_valid($id_pengguna, $tanggal) {
        $this->db->where('id_pengguna', $id_pengguna);
        $this->db->where('DATE(waktu)', $tanggal);
        $this->db->group_start();
        $this->db->where('di_dalam_radius', 1);
        $this->db->or_where('validasi_lokasi', 'disetujui');
        $this->db->group_end();
        return $this->db->get('log_absensi')->result();
    }

    public function insert_log($data) {
        return $this->db->insert('log_absensi', $data);
    }

    public function get_riwayat_pengguna($id_pengguna) {
        $this->db->order_by('waktu', 'DESC');
        return $this->db->get_where('log_absensi', ['id_pengguna' => $id_pengguna])->result();
    }

    public function get_log_luar_lokasi_by_sekolah($id_sekolah, $tanggal) {
        $this->db->select('log_absensi.*, pengguna.nama');
        $this->db->from('log_absensi');
        $this->db->join('pengguna', 'log_absensi.id_pengguna = pengguna.id_pengguna');
        $this->db->where('log_absensi.id_sekolah', $id_sekolah);
        $this->db->where('DATE(log_absensi.waktu)', $tanggal);
        $this->db->where('log_absensi.di_dalam_radius', 0);
        $this->db->order_by('log_absensi.waktu', 'DESC');
        return $this->db->get()->result();
    }

    public function get_log_by_id($id_log) {
        return $this->db->get_where('log_absensi', ['id_log' => $id_log])->row();
    }

    public function update_validasi_lokasi($id_log, $status, $id_validator) {
        $data = [
            'validasi_lokasi' => $status,
            'validasi_oleh' => $id_validator,
            'validasi_pada' => date('Y-m-d H:i:s')
        ];
        $this->db->where('id_log', $id_log);
        return $this->db->update('log_absensi', $data);
    }

    public function get_laporan_harian($id_sekolah, $tanggal) {
        $pegawai = $this->db->get_where('pengguna', ['id_sekolah' => $id_sekolah, 'peran' => 'pegawai'])->result();
        
        $laporan = [];
        foreach ($pegawai as $p) {
            $logs = $this->get_log_hari_ini_valid($p->id_pengguna, $tanggal);
            $izin = $this->db->where('id_pengguna', $p->id_pengguna)
                             ->where('status', 'disetujui')
                             ->where('tgl_mulai <=', $tanggal)
                             ->where('tgl_selesai >=', $tanggal)
                             ->get('pengajuan_izin')->row();
            
            $laporan[] = (object) [
                'pegawai' => $p,
                'logs' => $logs,
                'izin' => $izin
            ];
        }
        return $laporan;
    }
}
