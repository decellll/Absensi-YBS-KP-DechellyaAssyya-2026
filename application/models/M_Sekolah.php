<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Sekolah extends CI_Model {

    public function get_all() {
        return $this->db->get('sekolah')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('sekolah', ['id_sekolah' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('sekolah', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_sekolah', $id);
        return $this->db->update('sekolah', $data);
    }

    public function delete($id) {
        $this->db->where('id_sekolah', $id);
        return $this->db->delete('sekolah');
    }
}
