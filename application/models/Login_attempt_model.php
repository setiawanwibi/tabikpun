<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_attempt_model extends CI_Model
{
    private $table = 'login_attempts';
    private $max_attempts = 5;
    private $lockout_minutes = 15;

    public function record($username, $status)
    {
        return $this->db->insert($this->table, array(
            'username'     => $username,
            'ip_address'   => $this->input->ip_address(),
            'status'       => $status,
            'attempted_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function is_locked_out($username)
    {
        $since = date('Y-m-d H:i:s', strtotime("-{$this->lockout_minutes} minutes"));
        $this->db->where('ip_address', $this->input->ip_address());
        $this->db->where('username', $username);
        $this->db->where('status', 'failed');
        $this->db->where('attempted_at >=', $since);
        $count = $this->db->count_all_results($this->table);
        return $count >= $this->max_attempts;
    }

    public function get_recent($limit = 10)
    {
        $this->db->order_by('attempted_at', 'DESC');
        $this->db->limit((int) $limit);
        return $this->db->get($this->table)->result();
    }
}
