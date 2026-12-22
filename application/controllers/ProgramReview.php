<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProgramReview extends Auth_Controller
{
    public function index()
    {
        $this->render_portal('pages/pr_index', array(
            'page_title'  => 'Program Review',
            'active_menu' => 'program-review',
            'breadcrumb'  => array('Program Review'),
        ));
    }

    public function money_bulanan()
    {
        $this->render_portal('pages/pr_money_bulanan', array(
            'page_title'  => 'Monev Bulanan (Monev Kerjaan Perbulan)',
            'active_menu' => 'money-bulanan',
            'breadcrumb'  => array('Program Review', 'Monev Bulanan (Monev Kerjaan Perbulan)'),
        ));
    }

    public function system_audit()
    {
        $this->render_portal('pages/pr_system_audit', array(
            'page_title'  => 'System Audit',
            'active_menu' => 'system-audit',
            'breadcrumb'  => array('Program Review', 'System Audit'),
        ));
    }

    public function document_review()
    {
        $this->render_portal('pages/pr_document_review', array(
            'page_title'  => 'Document Review',
            'active_menu' => 'document-review',
            'breadcrumb'  => array('Program Review', 'Document Review'),
        ));
    }

    public function management_review()
    {
        $this->render_portal('pages/pr_management_review', array(
            'page_title'  => 'Management Review',
            'active_menu' => 'management-review',
            'breadcrumb'  => array('Program Review', 'Management Review'),
        ));
    }
}
