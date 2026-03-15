<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Auth');
    }

    public function login() {
        if ($this->session->userdata('id_pengguna')) {
            $this->redirect_dashboard();
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $this->_process_login('pegawai', 'auth/login', 'pegawai/dashboard');
        }
    }

    public function admin_login() {
        if ($this->session->userdata('id_pengguna')) {
            $this->redirect_dashboard();
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login_admin');
        } else {
            $this->_process_login('admin_sekolah', 'auth/admin_login', 'sekolah/dashboard');
        }
    }

    public function super_login() {
        if ($this->session->userdata('id_pengguna')) {
            $this->redirect_dashboard();
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login_super');
        } else {
            $this->_process_login('super_admin', 'auth/super_login', 'admin/dashboard');
        }
    }

    private function _process_login($required_role, $login_url, $redirect_url) {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->M_Auth->cek_login($username);

        if ($user && password_verify($password, $user->password_hash)) {
            // Cek Role
            if ($user->peran != $required_role) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
                redirect($login_url);
            }

            if ($user->status_aktif == 0) {
                $this->session->set_flashdata('error', 'Akun Anda dinonaktifkan.');
                redirect($login_url);
            }

            $data_session = [
                'id_pengguna' => $user->id_pengguna,
                'nama' => $user->nama,
                'peran' => $user->peran,
                'id_sekolah' => $user->id_sekolah,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data_session);
            redirect($redirect_url);
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah.');
            redirect($login_url);
        }
    }

    private function redirect_dashboard() {
        $peran = $this->session->userdata('peran');
        if ($peran == 'super_admin') {
            redirect('admin/dashboard');
        } elseif ($peran == 'admin_sekolah') {
            redirect('sekolah/dashboard');
        } elseif ($peran == 'pegawai') {
            redirect('pegawai/dashboard');
        }
    }

    public function logout() {
        $peran = $this->session->userdata('peran');
        $this->session->sess_destroy();
        
        if ($peran == 'super_admin') {
            redirect('login/super');
        } elseif ($peran == 'admin_sekolah') {
            redirect('login/admin');
        } else {
            redirect('login');
        }
    }
}
