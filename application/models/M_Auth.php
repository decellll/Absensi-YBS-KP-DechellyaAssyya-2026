<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Auth extends CI_Model {

    public function cek_login($username) {
        return $this->db->get_where('pengguna', ['username' => $username])->row();
    }
}
