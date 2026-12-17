<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model
{
    private $table = 'activity_logs';

    public function log($user_id, $action, $description)
    {
        return $this->db->insert($this->table, array(
            'user_id'     => $user_id ? (int) $user_id : NULL,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => $this->input->ip_address(),
            'created_at'  => date('Y-m-d H:i:s'),
        ));
    }

    public function get_all($limit = 50, $offset = 0, $action = '')
    {
        $this->db->select('activity_logs.*, users.username, users.full_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = activity_logs.user_id', 'left');
        if ($action !== '') {
            $this->db->where('activity_logs.action', $action);
        }
        $this->db->order_by('activity_logs.created_at', 'DESC');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }

    public function count_all($action = '')
    {
        if ($action !== '') {
            $this->db->where('action', $action);
        }
        return $this->db->count_all_results($this->table);
    }
}
