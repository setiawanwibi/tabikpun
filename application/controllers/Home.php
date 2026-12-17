<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends Auth_Controller
{
    public function index()
    {
        $this->render_portal('pages/home', array(
            'page_title' => 'Home',
            'active_menu' => 'home',
            'breadcrumb' => array('TABIK PUN', 'Home'),
        ));
    }
}
