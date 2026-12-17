<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('User_model', 'Login_attempt_model'));
    }

    public function index()
    {
        $this->render_admin('admin/dashboard', array(
            'page_title'      => 'Admin Dashboard',
            'active_menu'     => 'admin-dashboard',
            'stats'           => $this->User_model->get_stats(),
            'recent_attempts' => $this->Login_attempt_model->get_recent(10),
        ));
    }
}
