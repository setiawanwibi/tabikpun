<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Renlak extends Auth_Controller
{
    public function index()
    {
        $this->render_portal('pages/renlak', array(
            'page_title'  => 'Renlak',
            'active_menu' => 'renlak',
            'breadcrumb'  => array('TABIK PUN', 'Renlak'),
        ));
    }
}
