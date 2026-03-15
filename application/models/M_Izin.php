<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Izin extends CI_Model {

    public function get_by_pengguna($id_pengguna) {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get_where('pengajuan_izin', ['id_pengguna' => $id_pengguna])->result();
    }

    public function get_by_sekolah($id_sekolah) {
        $this->db->select('pengajuan_izin.*, pengguna.nama');
        $this->db->from('pengajuan_izin');
        $this->db->join('pengguna', 'pengajuan_izin.id_pengguna = pengguna.id_pengguna');
        $this->db->where('pengajuan_izin.id_sekolah', $id_sekolah);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        return $this->db->insert('pengajuan_izin', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_izin', $id);
        return $this->db->update('pengajuan_izin', $data);
    }
}
