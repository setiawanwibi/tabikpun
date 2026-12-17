<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CompetencyInnovation extends Auth_Controller
{
    private function _render_category($title, $lead, $active_menu, $tiles = array())
    {
        $this->render_portal('pages/category', array(
            'page_title'      => $title,
            'eyebrow'         => 'Competency & Innovation',
            'lead'            => $lead,
            'active_menu'     => $active_menu,
            'breadcrumb'      => array('Competency & Innovation', $title),
            'spreadsheet_url' => NULL, // Kebutuhan Migrasi dari Google Sites
            'tiles'           => $tiles,
        ));
    }

    public function index()
    {
        $this->_render_category(
            'Competency & Innovation',
            'Halaman informasi dan tautan program Competency & Innovation.',
            'competency-innovation'
        );
    }

    public function sop()
    {
        $this->_render_category(
            'SOP (Sistem Mutu ISO 9001 & ISO 37001)',
            'Dokumen Standard Operating Procedure (SOP), sertifikat QMS, dan integritas BBPOM.',
            'ci-sop',
            array(
                array('label' => 'ISO 9001: Dokumen Inspeksi (SALDOMU)', 'icon' => 'bi-journal-check'),
                array('label' => 'ISO 9001: Sertifikat QMS', 'icon' => 'bi-award'),
                array('label' => 'ISO 9001: SOP Makro Inspeksi Sarana Produksi & Distribusi', 'icon' => 'bi-file-earmark-text'),
                array('label' => 'ISO 37001: INTEGRITAS BBPOM', 'icon' => 'bi-shield-check'),
                array('label' => '1. POM-02.01/CFM.01/SOP.02 — Pembekuan, Pembatalan atau Pencabutan Izin/Perizinan Berusaha', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '2. POM-03.01/CFM.01/SOP.01 — Pengawasan Sarana/Fasilitas Produksi, Distribusi & Pelayanan Kefarmasian', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '3. POM-03.02/CFM.01/SOP.01 — Sampling dan Pengujian Sediaan Farmasi dan Pangan Olahan serta TL', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '4. POM-03.02/CFM.02/SOP.01 — Surveilan Keamanan Obat, OBA, SK, Kosmetik, Obat Kuasi serta TL', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '5. POM-03.02/CFM.02/SOP.02 — Penanganan Obat Palsu dan/atau Diduga Palsu', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '6. POM-03.02/CFM.03/SOP.02 — Penanganan Kejadian Luar Biasa Keracunan Pangan', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '7. POM-03.03/CFM.01/SOP.01 — Pengawasan Iklan Obat, OBA, Obat Kuasi & SK Sebelum Dipublikasikan', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '8. POM-03.03/CFM.01/SOP.02 — Pengawasan Promosi/Iklan dan Penandaan/Label Sesudah Dipublikasikan', 'icon' => 'bi-file-earmark-pdf'),
                array('label' => '9. POM-03.04/CFM.01/SOP.01 — Pengawasan Penandaan/Label Produk Tembakau dan Rokok Elektronik', 'icon' => 'bi-file-earmark-pdf'),
            )
        );
    }

    public function pelatihan()
    {
        $this->_render_category(
            'Riwayat & Rencana Pelatihan',
            'Informasi riwayat, rencana pelatihan, AKPK, dan Library of Competency.',
            'ci-pelatihan',
            array(
                array('label' => 'Riwayat dan Rencana Pelatihan', 'icon' => 'bi-calendar-check'),
                array('label' => 'AKPK', 'icon' => 'bi-clipboard-data'),
                array('label' => 'Library of Competency', 'icon' => 'bi-collection'),
            )
        );
    }

    public function new_innovation()
    {
        $this->_render_category(
            'New Innovation',
            'Kumpulan inovasi layanan dan sistem informasi BBPOM.',
            'ci-new-innovation',
            array(
                array('label' => 'Sikam', 'icon' => 'bi-globe'),
                array('label' => 'Tabik pun', 'icon' => 'bi-window-desktop'),
                array('label' => 'Klinik CAPA', 'icon' => 'bi-hospital'),
                array('label' => 'Sakai Sambaian', 'icon' => 'bi-chat-dots'),
                array('label' => 'Ngupi Pai', 'icon' => 'bi-cup-hot'),
            )
        );
    }
}
