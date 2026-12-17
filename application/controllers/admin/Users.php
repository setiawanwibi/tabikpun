<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('User_model', 'Activity_log_model'));
        $this->load->library('pagination');
    }

    public function index()
    {
        $search = trim((string) $this->input->get('q', TRUE));
        $role   = trim((string) $this->input->get('role', TRUE));
        $status = trim((string) $this->input->get('status', TRUE));
        $page   = max(1, (int) $this->input->get('page'));
        $limit  = 15;
        $offset = ($page - 1) * $limit;

        $total_rows = $this->User_model->count_filtered($search, $role, $status);

        $this->render_admin('admin/users', array(
            'page_title'  => 'Manajemen Pengguna',
            'active_menu' => 'admin-users',
            'users'       => $this->User_model->get_filtered($search, $role, $status, $limit, $offset),
            'total_rows'  => $total_rows,
            'page'        => $page,
            'limit'       => $limit,
            'search'      => $search,
            'role'        => $role,
            'status'      => $status,
        ));
    }

    public function create()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/users');
        }

        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[100]|alpha_dash|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[user,admin]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('admin_error', validation_errors(' ', ' '));
            redirect('admin/users');
        }

        $username = $this->input->post('username', TRUE);
        $new_id = $this->User_model->create(array(
            'full_name' => $this->input->post('full_name', TRUE),
            'username'  => $username,
            'password'  => password_hash($this->input->post('password', FALSE), PASSWORD_DEFAULT),
            'role'      => $this->input->post('role', TRUE),
            'status'    => $this->input->post('status', TRUE),
        ));

        $this->Activity_log_model->log(
            $this->current_user->id,
            'USER_CREATE',
            'Menambahkan pengguna baru: ' . $username . ' (ID: ' . $new_id . ')'
        );

        $this->session->set_flashdata('admin_success', 'Pengguna baru berhasil ditambahkan.');
        redirect('admin/users');
    }

    public function update($id)
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/users');
        }

        $user = $this->User_model->get_by_id($id);
        if (!$user) {
            show_404();
        }

        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[100]|alpha_dash');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[user,admin]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('admin_error', validation_errors(' ', ' '));
            redirect('admin/users');
        }

        $new_username = $this->input->post('username', TRUE);
        $existing = $this->User_model->get_by_username($new_username);
        if ($existing && (int) $existing->id !== (int) $id) {
            $this->session->set_flashdata('admin_error', 'Username sudah digunakan oleh akun lain.');
            redirect('admin/users');
        }

        $new_role   = $this->input->post('role', TRUE);
        $new_status = $this->input->post('status', TRUE);

        // FR-10: Prevent disabling or demoting the only active admin
        if ($user->role === 'admin' && $user->status === 'active' && ($new_role !== 'admin' || $new_status !== 'active')) {
            if ($this->User_model->count_active_admins() <= 1) {
                $this->session->set_flashdata('admin_error', 'Tidak dapat menonaktifkan atau mengubah role satu-satunya administrator aktif.');
                redirect('admin/users');
            }
        }

        $this->User_model->update($id, array(
            'full_name' => $this->input->post('full_name', TRUE),
            'username'  => $new_username,
            'role'      => $new_role,
            'status'    => $new_status,
        ));

        $this->Activity_log_model->log(
            $this->current_user->id,
            'USER_UPDATE',
            'Memperbarui pengguna: ' . $new_username . ' (ID: ' . $id . ')'
        );

        $this->session->set_flashdata('admin_success', 'Data pengguna berhasil diperbarui.');
        redirect('admin/users');
    }

    public function reset_password($id)
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/users');
        }

        $user = $this->User_model->get_by_id($id);
        if (!$user) {
            show_404();
        }

        $this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[8]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('admin_error', validation_errors(' ', ' '));
            redirect('admin/users');
        }

        $this->User_model->update($id, array(
            'password' => password_hash($this->input->post('password', FALSE), PASSWORD_DEFAULT),
        ));

        $this->Activity_log_model->log(
            $this->current_user->id,
            'USER_RESET_PASSWORD',
            'Mereset password pengguna: ' . $user->username . ' (ID: ' . $id . ')'
        );

        $this->session->set_flashdata('admin_success', 'Password pengguna berhasil direset.');
        redirect('admin/users');
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/users');
        }

        $user = $this->User_model->get_by_id($id);
        if (!$user) {
            show_404();
        }

        // FR-10: Prevent deleting the only active admin
        if ($user->role === 'admin' && $user->status === 'active' && $this->User_model->count_active_admins() <= 1) {
            $this->session->set_flashdata('admin_error', 'Tidak dapat menghapus satu-satunya administrator aktif.');
            redirect('admin/users');
        }

        $this->User_model->delete($id);
        $this->Activity_log_model->log(
            $this->current_user->id,
            'USER_DELETE',
            'Menghapus pengguna: ' . $user->username . ' (ID: ' . $id . ')'
        );

        $this->session->set_flashdata('admin_success', 'Pengguna berhasil dihapus.');
        redirect('admin/users');
    }
}
