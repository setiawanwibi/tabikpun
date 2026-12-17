<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ActivityLogs extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Activity_log_model');
    }

    public function index()
    {
        $action = trim((string) $this->input->get('action', TRUE));
        $page   = max(1, (int) $this->input->get('page'));
        $limit  = 25;
        $offset = ($page - 1) * $limit;

        $this->render_admin('admin/activity_logs', array(
            'page_title'  => 'Activity Logs',
            'active_menu' => 'admin-logs',
            'logs'        => $this->Activity_log_model->get_all($limit, $offset, $action),
            'total_rows'  => $this->Activity_log_model->count_all($action),
            'page'        => $page,
            'limit'       => $limit,
            'action'      => $action,
        ));
    }
}
