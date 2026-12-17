<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Auth_model', 'Login_attempt_model', 'Activity_log_model'));
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('home');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password', FALSE);

                if ($this->Login_attempt_model->is_locked_out($username)) {
                    $this->session->set_flashdata('auth_error', 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam 15 menit.');
                    redirect('login');
                }

                $user = $this->Auth_model->attempt($username, $password);
                if ($user) {
                    $this->Login_attempt_model->record($username, 'success');
                    $this->session->sess_regenerate(TRUE);
                    $this->session->set_userdata(array(
                        'user_id'   => $user->id,
                        'username'  => $user->username,
                        'full_name' => $user->full_name,
                        'role'      => $user->role,
                    ));
                    $this->Activity_log_model->log($user->id, 'LOGIN_SUCCESS', 'Login berhasil ke portal TABIK PUN.');
                    redirect('home');
                } else {
                    $this->Login_attempt_model->record($username, 'failed');
                    $this->Activity_log_model->log(NULL, 'LOGIN_FAILED', 'Percobaan login gagal untuk username: ' . $username);
                    // FR-01: Generic error message that does not leak username existence
                    $this->session->set_flashdata('auth_error', 'Username atau password tidak valid, atau akun tidak aktif.');
                    redirect('login');
                }
            }
        }

        $this->load->view('auth/login');
    }

    public function logout()
    {
        $user_id = $this->session->userdata('user_id');
        if ($user_id) {
            $this->Activity_log_model->log($user_id, 'LOGOUT', 'Pengguna keluar dari sistem.');
        }
        $this->session->sess_destroy();
        redirect('login');
    }
}
