<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CompetencyInnovation extends Auth_Controller
{
    public function index()
    {
        $this->render_portal('pages/ci_index', array(
            'page_title'  => 'Competency & Innovation',
            'active_menu' => 'competency-innovation',
            'breadcrumb'  => array('Competency & Innovation'),
        ));
    }

    public function sop()
    {
        $this->render_portal('pages/ci_sop', array(
            'page_title'  => 'SOP (Sistem Mutu ISO 9001 & ISO 37001)',
            'active_menu' => 'ci-sop',
            'breadcrumb'  => array('Competency & Innovation', 'SOP (Sistem Mutu ISO 9001 & ISO 37001)'),
        ));
    }

    public function pelatihan()
    {
        $this->render_portal('pages/ci_pelatihan', array(
            'page_title'  => 'Riwayat & Rencana Pelatihan',
            'active_menu' => 'ci-pelatihan',
            'breadcrumb'  => array('Competency & Innovation', 'Riwayat & Rencana Pelatihan'),
        ));
    }

    public function new_innovation()
    {
        $this->render_portal('pages/ci_new_innovation', array(
            'page_title'  => 'New Innovation',
            'active_menu' => 'ci-new-innovation',
            'breadcrumb'  => array('Competency & Innovation', 'New Innovation'),
        ));
    }
}
