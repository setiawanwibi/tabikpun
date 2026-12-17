<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller for authenticated internal pages.
 */
class Auth_Controller extends CI_Controller
{
    protected $current_user;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');

        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('login');
        }

        // Re-validate user existence and active status on every request (FR-02)
        $user = $this->User_model->get_by_id((int) $user_id);
        if (!$user || $user->status !== 'active') {
            $this->session->sess_destroy();
            redirect('login');
        }

        $this->current_user = $user;
    }

    protected function render_portal($view, $data = array())
    {
        $data['current_user'] = $this->current_user;
        $data['content_view'] = $view;
        $this->load->view('layouts/portal', $data);
    }
}

/**
 * Base Controller for Administrator-only pages (SEC-02, SEC-03).
 */
class Admin_Controller extends Auth_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->current_user->role !== 'admin') {
            show_error('Akses ditolak. Halaman ini hanya untuk Administrator.', 403, '403 Forbidden');
        }
    }

    protected function render_admin($view, $data = array())
    {
        $data['current_user'] = $this->current_user;
        $data['content_view'] = $view;
        $this->load->view('layouts/admin', $data);
    }
}
