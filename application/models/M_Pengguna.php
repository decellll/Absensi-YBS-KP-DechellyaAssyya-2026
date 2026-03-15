<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Pengguna extends CI_Model {

    public function get_all() {
        $this->db->select('pengguna.*, sekolah.nama_sekolah');
        $this->db->from('pengguna');
        $this->db->join('sekolah', 'pengguna.id_sekolah = sekolah.id_sekolah', 'left');
        return $this->db->get()->result();
    }

    public function get_by_sekolah($id_sekolah) {
        $this->db->select('pengguna.*, sekolah.nama_sekolah');
        $this->db->from('pengguna');
        $this->db->join('sekolah', 'pengguna.id_sekolah = sekolah.id_sekolah', 'left');
        $this->db->where('pengguna.id_sekolah', $id_sekolah);
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('pengguna', ['id_pengguna' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('pengguna', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_pengguna', $id);
        return $this->db->update('pengguna', $data);
    }

    public function delete($id) {
        $this->db->where('id_pengguna', $id);
        return $this->db->delete('pengguna');
    }
    
    public function count_by_role($role) {
        $this->db->where('peran', $role);
        return $this->db->count_all_results('pengguna');
    }
}
