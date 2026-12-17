<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function attempt($username, $password)
    {
        $user = $this->User_model->get_by_username($username);
        if (!$user) {
            return FALSE;
        }
        if ($user->status !== 'active') {
            return FALSE;
        }
        if (!password_verify($password, $user->password)) {
            return FALSE;
        }

        $this->User_model->update($user->id, array(
            'last_login' => date('Y-m-d H:i:s'),
        ));

        return $user;
    }
}
