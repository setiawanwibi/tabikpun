<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BisnisProses extends Auth_Controller
{
    public function index()
    {
        $this->render_portal('pages/bp_index', array(
            'page_title'  => 'Bisnis Proses',
            'active_menu' => 'bisnis-proses',
            'breadcrumb'  => array('Bisnis Proses'),
        ));
    }

    public function sarana_distribusi()
    {
        $this->render_portal('pages/sarana_distribusi', array(
            'page_title'  => 'Sarana Distribusi',
            'active_menu' => 'sarana-distribusi',
            'breadcrumb'  => array('Bisnis Proses', 'Sarana Distribusi'),
        ));
    }

    public function distribusi_obat()
    {
        $this->render_portal('pages/distribusi_obat', array(
            'page_title'  => 'Distribusi Produk Farmasi',
            'active_menu' => 'distribusi-obat',
            'breadcrumb'  => array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Obat'),
        ));
    }

    public function distribusi_pangan()
    {
        $this->render_portal('pages/distribusi_pangan', array(
            'page_title'  => 'Distribusi Pangan',
            'active_menu' => 'distribusi-pangan',
            'breadcrumb'  => array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Pangan'),
        ));
    }

    public function distribusi_kosmetik()
    {
        $this->render_portal('pages/distribusi_kosmetik', array(
            'page_title'  => 'Distribusi Kosmetik',
            'active_menu' => 'distribusi-kosmetik',
            'breadcrumb'  => array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi Kosmetik'),
        ));
    }

    public function distribusi_oba_sk()
    {
        $this->render_portal('pages/distribusi_oba_sk', array(
            'page_title'  => 'Distribusi OBA & SK',
            'active_menu' => 'distribusi-oba-sk',
            'breadcrumb'  => array('Bisnis Proses', 'Sarana Distribusi', 'Distribusi OBA & SK'),
        ));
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
        $this->render_portal('pages/sampling_uji_monev_tms', array(
            'page_title'  => 'Sampling, Uji & Monev TMS',
            'active_menu' => 'sampling-uji-monev-tms',
            'breadcrumb'  => array('Bisnis Proses', 'Sampling, Uji & Monev TMS'),
        ));
    }

    public function tl_sampel_tms()
    {
        $this->render_portal('pages/tl_sampel_tms', array(
            'page_title'  => 'TL Sampel TMS',
            'active_menu' => 'tl-sampel-tms',
            'breadcrumb'  => array('Bisnis Proses', 'Sampling, Uji & Monev TMS', 'TL Sampel TMS'),
        ));
    }

    public function temuan_produk()
    {
        $this->render_portal('pages/temuan_produk', array(
            'page_title'  => 'Temuan Produk',
            'active_menu' => 'temuan-produk',
            'breadcrumb'  => array('Bisnis Proses', 'Sampling, Uji & Monev TMS', 'Temuan Produk'),
        ));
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
        $this->render_portal('pages/sppg', array(
            'page_title'  => 'Pengawasan SPPG',
            'active_menu' => 'sppg',
            'breadcrumb'  => array('Bisnis Proses', 'SPPG'),
        ));
    }

    public function pendampingan_haccp_sppg()
    {
        $this->render_portal('pages/pendampingan_haccp_sppg', array(
            'page_title'  => 'Pendampingan HACCP untuk SPPG',
            'active_menu' => 'pendampingan-haccp-sppg',
            'breadcrumb'  => array('Bisnis Proses', 'SPPG', 'Pendampingan HACCP untuk SPPG'),
        ));
    }

    public function klb()
    {
        $this->render_portal('pages/klb', array(
            'page_title'  => 'KLB',
            'active_menu' => 'klb',
            'breadcrumb'  => array('Bisnis Proses', 'SPPG', 'KLB'),
        ));
    }

    public function tembakau()
    {
        $this->render_portal('pages/tembakau', array(
            'page_title'  => 'Produk Tembakau & Rokok Elektronik',
            'active_menu' => 'tembakau',
            'breadcrumb'  => array('Bisnis Proses', 'Tembakau/Rokok Elektronik'),
        ));
    }

    public function cesium_137()
    {
        $this->render_portal('pages/cesium_137', array(
            'page_title'  => 'Pengawasan Cesium-137',
            'active_menu' => 'cesium-137',
            'breadcrumb'  => array('Bisnis Proses', 'Cesium-137'),
        ));
    }

    public function tl_pengaduan()
    {
        $this->render_portal('pages/tl_pengaduan', array(
            'page_title'  => 'TL Pengaduan Konsumen',
            'active_menu' => 'tl-pengaduan',
            'breadcrumb'  => array('Bisnis Proses', 'SPPG', 'TL Pengaduan Konsumen'),
        ));
    }

    public function dak()
    {
        $this->render_portal('pages/dak', array(
            'page_title'  => 'DAK',
            'active_menu' => 'dak',
            'breadcrumb'  => array('Bisnis Proses', 'SPPG', 'DAK'),
        ));
    }

    public function iku_tl()
    {
        $this->render_portal('pages/iku_tl', array(
            'page_title'  => 'Perhitungan IKU Tindaklanjut',
            'active_menu' => 'iku-tl',
            'breadcrumb'  => array('Bisnis Proses', 'IKU TL'),
        ));
    }

    public function monev_email()
    {
        $this->render_portal('pages/monev_email', array(
            'page_title'  => 'Monev Email',
            'active_menu' => 'monev-email',
            'breadcrumb'  => array('Bisnis Proses', 'IKU TL', 'Monev Email'),
        ));
    }
}
