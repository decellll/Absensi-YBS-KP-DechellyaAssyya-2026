<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $peran = $this->session->userdata('peran');
        if ($peran == 'super_admin') {
            redirect('admin/dashboard');
        } elseif ($peran == 'admin_sekolah') {
            redirect('sekolah/dashboard');
        } elseif ($peran == 'pegawai') {
            redirect('pegawai/dashboard');
        }
    }
}
