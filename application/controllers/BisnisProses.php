<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BisnisProses extends Auth_Controller
{
    private function _render_category($title, $eyebrow, $lead, $active_menu, $breadcrumb, $actions = array(), $tiles = array())
    {
        $this->render_portal('pages/category', array(
            'page_title'      => $title,
            'eyebrow'         => $eyebrow,
            'lead'            => $lead,
            'active_menu'     => $active_menu,
            'breadcrumb'      => $breadcrumb,
            'spreadsheet_url' => NULL, // Kebutuhan Migrasi dari Google Sites
            'actions'         => $actions,
            'tiles'           => $tiles,
        ));
    }

    public function sarana_distribusi()
    {
        $this->_render_category(
            'Sarana Distribusi',
            'Bisnis Proses',
            'Informasi dan tautan pengawasan Sarana Distribusi.',
            'sarana-distribusi',
            array('Bisnis Proses', 'Sarana Distribusi')
        );
    }

    public function distribusi_obat()
    {
        $this->_render_category(
            'Distribusi Produk Farmasi',
            'Bisnis Proses / Sarana Distribusi',
            'Catatan bukti inspeksi dan penyimpanan tautan Distribusi Produk Farmasi.',
            'distribusi-obat',
            array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Obat'),
            array(
                array('label' => 'Input Distribusi Farmasi 2025', 'url' => NULL),
                array('label' => 'Input Distribusi Farmasi 2026', 'url' => NULL),
            )
        );
    }

    public function distribusi_pangan()
    {
        $this->_render_category(
            'Distribusi Pangan',
            'Bisnis Proses / Sarana Distribusi',
            'Catatan bukti inspeksi dan penyimpanan tautan Distribusi Pangan.',
            'distribusi-pangan',
            array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Pangan'),
            array(
                array('label' => 'Input Distribusi Pangan 2025', 'url' => NULL),
                array('label' => 'Input Distribusi Pangan 2026', 'url' => NULL),
            )
        );
    }

    public function distribusi_kosmetik()
    {
        $this->_render_category(
            'Distribusi Kosmetik',
            'Bisnis Proses / Sarana Distribusi',
            'Catatan bukti inspeksi dan penyimpanan tautan Distribusi Kosmetik.',
            'distribusi-kosmetik',
            array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Kosmetik'),
            array(
                array('label' => 'Input Distribusi Kosmetik 2025', 'url' => NULL),
                array('label' => 'Input Distribusi Kosmetik 2026', 'url' => NULL),
            )
        );
    }

    public function distribusi_oba_sk()
    {
        $this->_render_category(
            'Distribusi OBA & SK',
            'Bisnis Proses / Sarana Distribusi',
            'Catatan bukti inspeksi dan penyimpanan tautan Distribusi OBA & SK.',
            'distribusi-oba-sk',
            array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi OBA & SK'),
            array(
                array('label' => 'Input Distribusi OBA & SK 2025', 'url' => NULL),
                array('label' => 'Input Distribusi OBA & SK 2026', 'url' => NULL),
            )
        );
    }

    public function sarprod_md()
    {
        $this->render_portal('pages/sarprod_md', array(
            'page_title'  => 'Sarprod MD',
            'active_menu' => 'sarprod-md',
            'breadcrumb'  => array('Bisnis Proses', 'Sarprod MD'),
        ));
    }

    public function sarprod_oba()
    {
        $this->render_portal('pages/sarprod_oba', array(
            'page_title'  => 'Sarprod OBA',
            'active_menu' => 'sarprod-oba',
            'breadcrumb'  => array('Bisnis Proses', 'Sarprod OBA'),
        ));
    }

    public function sarprod_kosmetik()
    {
        $this->render_portal('pages/sarprod_kosmetik', array(
            'page_title'  => 'Sarprod Kosmetik',
            'active_menu' => 'sarprod-kosmetik',
            'breadcrumb'  => array('Bisnis Proses', 'Sarprod Kosmetik'),
        ));
    }

    public function sampling_uji_monev_tms()
    {
        $this->_render_category(
            'Sampling, Uji & Monev TMS',
            'Bisnis Proses',
            'Informasi dan tautan kegiatan Sampling, Pengujian, serta Monitoring & Evaluasi Tidak Memenuhi Syarat (TMS).',
            'sampling-uji-monev-tms',
            array('Bisnis Proses', 'Sampling, Uji & Monev TMS')
        );
    }

    public function tl_sampel_tms()
    {
        $this->_render_category(
            'TL Sampel TMS',
            'Bisnis Proses / Sampling, Uji & Monev TMS',
            'Catatan bukti inspeksi dan penyimpanan tautan Tindak Lanjut Sampel Tidak Memenuhi Syarat (TMS).',
            'tl-sampel-tms',
            array('Bisnis Proses', 'Sampling, Uji & Monev TMS', 'TL Sampel TMS')
        );
    }

    public function temuan_produk()
    {
        $this->_render_category(
            'Temuan Produk',
            'Bisnis Proses / Sampling, Uji & Monev TMS',
            'Catatan bukti inspeksi dan penyimpanan tautan Temuan Produk.',
            'temuan-produk',
            array('Bisnis Proses', 'Sampling, Uji & Monev TMS', 'Temuan Produk')
        );
    }

    public function iklan()
    {
        $this->render_portal('pages/iklan', array(
            'page_title'  => 'Iklan',
            'active_menu' => 'iklan',
            'breadcrumb'  => array('Bisnis Proses', 'Iklan'),
        ));
    }

    public function sppg()
    {
        $this->_render_category(
            'Pengawasan SPPG',
            'Bisnis Proses / SPPG',
            'Informasi dan tautan pengawasan Satuan Pelayanan Pemenuhan Gizi (SPPG).',
            'sppg',
            array('Bisnis Proses', 'SPPG'),
            array(
                array('label' => 'Master Form SPPG', 'url' => NULL),
                array('label' => 'INPUT PENGAWASAN MBG (Oleh Petugas)', 'url' => NULL),
                array('label' => 'Pelaporan Pemeriksaan SPPG ke Pusat (Oleh Katim)', 'url' => NULL),
                array('label' => 'SOP ATP Swab Test', 'url' => NULL),
            )
        );
    }

    public function pendampingan_haccp_sppg()
    {
        $this->_render_category(
            'Pendampingan HACCP untuk SPPG',
            'Bisnis Proses / SPPG',
            'Informasi dan tautan Pendampingan HACCP untuk SPPG.',
            'pendampingan-haccp-sppg',
            array('Bisnis Proses', 'SPPG', 'Pendampingan HACCP untuk SPPG')
        );
    }

    public function klb()
    {
        $this->_render_category(
            'KLB',
            'Bisnis Proses / SPPG',
            'Informasi dan tautan Kejadian Luar Biasa (KLB).',
            'klb',
            array('Bisnis Proses', 'SPPG', 'KLB')
        );
    }

    public function tembakau()
    {
        $this->_render_category(
            'Produk Tembakau & Rokok Elektronik',
            'Bisnis Proses',
            'Regulasi, penugasan, target IKU, dan dokumen pengawasan produk tembakau & rokok elektronik.',
            'tembakau',
            array('Bisnis Proses', 'Tembakau/Rokok Elektronik'),
            array(),
            array(
                array('label' => 'PerBPOM ttg Rokok', 'icon' => 'bi-journal-text'),
                array('label' => 'SK Penugasan 17 sampel/bulan', 'icon' => 'bi-file-earmark-check'),
                array('label' => 'Manual IKU Rokok', 'icon' => 'bi-book'),
                array('label' => 'Target IKU', 'icon' => 'bi-bullseye'),
                array('label' => 'RHPK Rokok 2025', 'icon' => 'bi-file-earmark-spreadsheet'),
                array('label' => 'RENJA ROKOK', 'icon' => 'bi-calendar-check'),
            )
        );
    }

    public function cesium_137()
    {
        $this->_render_category(
            'Pengawasan Cesium-137',
            'Bisnis Proses',
            'Pengawasan Cesium-137 terhadap Rempah asal Lampung untuk keperluan eksport dilakukan bersama antara Ditwas Distribusi Pangan Olahan Badan POM, Balai Besar POM di Bandar Lampung, dan Bapeten.',
            'cesium-137',
            array('Bisnis Proses', 'Cesium-137'),
            array(
                array('label' => 'Master Form Cesium', 'url' => NULL),
                array('label' => 'Input Pengawasan Cesium 137', 'url' => NULL),
            )
        );
    }

    public function tl_pengaduan()
    {
        $this->_render_category(
            'TL Pengaduan Konsumen',
            'Bisnis Proses / SPPG',
            'Catatan bukti inspeksi dan penyimpanan tautan Tindak Lanjut Pengaduan Konsumen.',
            'tl-pengaduan',
            array('Bisnis Proses', 'SPPG', 'TL Pengaduan Konsumen')
        );
    }

    public function dak()
    {
        $this->_render_category(
            'DAK',
            'Bisnis Proses / SPPG',
            'Catatan bukti inspeksi dan penyimpanan tautan Dana Alokasi Khusus (DAK).',
            'dak',
            array('Bisnis Proses', 'SPPG', 'DAK')
        );
    }

    public function iku_tl()
    {
        $this->_render_category(
            'Perhitungan IKU Tindaklanjut',
            'Bisnis Proses / IKU TL',
            'Monitoring dan evaluasi Indikator Kinerja Utama Tindak Lanjut (IKU TL).',
            'iku-tl',
            array('Bisnis Proses', 'IKU TL'),
            array(
                array('label' => 'Monitoring IKU TL', 'url' => NULL),
                array('label' => 'Monev Carry Over 2025', 'url' => NULL),
            )
        );
    }

    public function monev_email()
    {
        $this->_render_category(
            'Monev Email',
            'Bisnis Proses / IKU TL',
            'Monitoring dan evaluasi tindak lanjut melalui email.',
            'monev-email',
            array('Bisnis Proses', 'IKU TL', 'Monev Email')
        );
    }
}
