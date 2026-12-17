<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'users';

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => (int) $id))->row();
    }

    public function get_by_username($username)
    {
        return $this->db->get_where($this->table, array('username' => $username))->row();
    }

    public function get_stats()
    {
        $total    = $this->db->count_all($this->table);
        $active   = $this->db->where('status', 'active')->count_all_results($this->table);
        $inactive = $this->db->where('status', 'inactive')->count_all_results($this->table);
        $admins   = $this->db->where('role', 'admin')->count_all_results($this->table);

        return array(
            'total'    => $total,
            'active'   => $active,
            'inactive' => $inactive,
            'admins'   => $admins,
        );
    }

    public function count_active_admins()
    {
        return $this->db
            ->where('role', 'admin')
            ->where('status', 'active')
            ->count_all_results($this->table);
    }

    public function get_filtered($search = '', $role = '', $status = '', $limit = 15, $offset = 0)
    {
        $this->_apply_filters($search, $role, $status);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get($this->table)->result();
    }

    public function count_filtered($search = '', $role = '', $status = '')
    {
        $this->_apply_filters($search, $role, $status);
        return $this->db->count_all_results($this->table);
    }

    private function _apply_filters($search, $role, $status)
    {
        if ($search !== '') {
            $this->db->group_start()
                ->like('full_name', $search)
                ->or_like('username', $search)
                ->group_end();
        }
        if ($role !== '') {
            $this->db->where('role', $role);
        }
        if ($status !== '') {
            $this->db->where('status', $status);
        }
    }

    public function create($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }
}
