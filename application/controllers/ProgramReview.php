<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProgramReview extends Auth_Controller
{
    private function _render_category($title, $lead, $active_menu, $actions = array())
    {
        $this->render_portal('pages/category', array(
            'page_title'      => $title,
            'eyebrow'         => 'Program Review',
            'lead'            => $lead,
            'active_menu'     => $active_menu,
            'breadcrumb'      => array('Program Review', $title),
            'spreadsheet_url' => NULL, // Kebutuhan Migrasi dari Google Sites
            'actions'         => $actions,
        ));
    }

    public function money_bulanan()
    {
        $this->_render_category(
            'Monev Bulanan (Monev Kerjaan Perbulan)',
            'Monitoring & Evaluasi pekerjaan bulanan serta referensi tarif transport (travel) luar kota tim inspeksi 2026.',
            'money-bulanan',
            array(
                array('label' => 'PPT Monev Bulanan - Sipadupinter', 'url' => NULL),
            )
        );
    }

    public function system_audit()
    {
        $this->_render_category(
            'System Audit',
            'Informasi dan tautan Google Spreadsheet System Audit.',
            'system-audit'
        );
    }

    public function document_review()
    {
        $this->_render_category(
            'Document Review',
            'Informasi dan tautan Google Spreadsheet Document Review.',
            'document-review',
            array(
                array('label' => 'SOP Review', 'url' => NULL),
                array('label' => 'Risk Register Review', 'url' => NULL),
            )
        );
    }

    public function management_review()
    {
        $this->_render_category(
            'Management Review',
            'Informasi dan tautan Google Spreadsheet Management Review.',
            'management-review'
        );
    }
}
