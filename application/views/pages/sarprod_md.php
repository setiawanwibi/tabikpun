<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses / Sarana Produksi</div>
  <h2 class="tp-editorial-title">IKU SARANA PRODUKSI PANGAN &ndash; MD</h2>
  <p class="tp-editorial-lead">
    Pusat tautan realisasi, target sertifikasi, pedoman pemeriksaan, template dokumen, dan database pengawasan Sarana Produksi Pangan (MD).
  </p>
</div>

<!-- Realisasi & Target Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Realisasi &amp; Target Utama</h3>
  <div class="row g-2">
    <?php
    $primary_buttons = array(
        array('label' => 'Realisasi 2024', 'url' => 'https://docs.google.com/spreadsheets/d/1064yV-cdf4Tn18ZQi_R8hbiIedbyZBWqOOhXZEGfzhs/edit?gid=155464861#gid=155464861'),
        array('label' => 'Realisasi 2025', 'url' => 'https://docs.google.com/spreadsheets/d/1pPUf1HB-Kh2ArRht3-5MI8Q5cM1i23Vik2utZm8Iubs/edit?gid=1814772180#gid=1814772180'),
        array('label' => 'Realisasi 2026', 'url' => 'https://docs.google.com/spreadsheets/d/1-2sj7ou6Xr_XxQ_bzFVTvQKQT7TpCgNGPSAhjpSBWdg/edit?gid=1343921049#gid=1343921049'),
        array('label' => 'Target Sertifikasi', 'url' => 'https://docs.google.com/spreadsheets/d/13FHGAjvkZstVLZ2YPLTg4cobtHADVmJh/edit?gid=615649911#gid=615649911'),
        array('label' => 'Sampel TMS', 'url' => 'https://docs.google.com/spreadsheets/d/1nBcQxwJ6tl1VvvhEIQNBawnOUwbb9-pFQBdqBkAHzac/edit?gid=400673562#gid=400673562'),
    );
    foreach ($primary_buttons as $btn):
      $has_url = !empty($btn['url']);
    ?>
      <div class="col-6 col-md-4 col-lg">
        <a
          href="<?= $has_url ? html_escape($btn['url']) : '#' ?>"
          <?= $has_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?>
          class="btn btn-tp-primary w-100 py-2 text-center"
        >
          <i class="bi bi-file-earmark-spreadsheet me-1"></i><?= html_escape($btn['label']) ?>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Grid Kotak-Kotak Menu Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Dokumen, Pedoman &amp; Database Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Definisi Operasional', 'url' => 'https://docs.google.com/document/d/1sSO_hUxYxjw2wBLaQv_7S8ZkDBOGaUIL/edit', 'icon' => 'bi-book'),
        array('label' => 'Target IKU', 'url' => 'https://docs.google.com/spreadsheets/u/0/d/1kGAQ-CdK6Klzxfy7TqAc6k_b9Ggvqgdv0Ras5ih_Q9I/htmlview#', 'icon' => 'bi-bullseye'),
        array('label' => 'Target Kuanti & Kualitatif FORTIFIKASI (8 Juli 2026)', 'url' => 'https://drive.google.com/drive/folders/19VcizAYRkXTzccXrHrBkHReNKWJjfLDL', 'icon' => 'bi-bar-chart'),
        array('label' => 'Portal Data Base Wasprod 2026', 'url' => 'https://docs.google.com/spreadsheets/d/1bk35IYj0PdXgygmRdqVQxtreTdMiFMPBZENOpKoN1c0/edit?gid=1355625930#gid=1355625930', 'icon' => 'bi-database'),
        array('label' => 'Definisi Operasional (DO)', 'url' => 'https://docs.google.com/document/d/1qplehgIiMvfjtLq7JGN0xKBgCGNhO-dZ/edit', 'icon' => 'bi-book'),
        array('label' => 'DO Lengkap', 'url' => 'https://drive.google.com/drive/folders/1nX3tuDjQnurrUVCMU12Xe4kUP7OoaoBN', 'icon' => 'bi-file-text'),
        array('label' => 'Target IKU Yang Harus Dikendalikan Dengan Baik ', 'url' => 'https://docs.google.com/spreadsheets/u/0/d/1kGAQ-CdK6Klzxfy7TqAc6k_b9Ggvqgdv0Ras5ih_Q9I/htmlview#', 'icon' => 'bi-bullseye'),
        array('label' => 'Pedoman Pemeriksaan MD', 'url' => 'https://drive.google.com/file/d/1jc3ZTrjzqLuRy-QwqP3scjSJHuHwdniI/view', 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman Pemeriksaan SPP-IRT', 'url' => 'https://jdih.pom.go.id/download/rule/640/HK.03.1.23.04.12.2207/2012/Tata%20Cara%20Pemeriksaan%20Sarana%20Produksi%20Pangan%20Industri%20Rumah%20Tangga', 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman CPPOB Kemenperind', 'url' => 'https://peraturan.go.id/files/bn358-2010.pdf', 'icon' => 'bi-journal-bookmark'),
        array('label' => 'Pedoman Tindak Lanjut', 'url' => 'https://drive.google.com/file/d/1-hLwLA7N0Jf3d85pj5ScVtbQuNRJP0h3/view', 'icon' => 'bi-arrow-return-right'),
        array('label' => 'Template Surat Tindak Lanjut (TL)', 'url' => 'https://docs.google.com/document/d/163rv7UKNO87TqYfpTOtPpbLq3q0xBJfE/edit', 'icon' => 'bi-envelope-paper'),
        array('label' => 'Perusahaan yang sudah IP CPPOB', 'url' => 'https://docs.google.com/spreadsheets/d/1D4gOBN3q5ffbp3BTIUyYXT-XroYGSXZwjj5io1FrJfU/edit?gid=1903453586#gid=1903453586', 'icon' => 'bi-building-check'),
        array('label' => 'Kontak CPPOB', 'url' => 'https://docs.google.com/spreadsheets/d/1KJu2Q2sxKeuzkghgdRxAPPksR8yzdKuS/edit?gid=957649831#gid=957649831', 'icon' => 'bi-person-lines-fill'),
        array('label' => 'RAPK Target', 'url' => 'https://docs.google.com/spreadsheets/d/1cMM9DTGTzfQeuj9UK10SVUJeScDfpQZn/edit?gid=1547462030#gid=1547462030', 'icon' => 'bi-graph-up'),
        array('label' => 'Template Dokumen Audit', 'url' => 'https://drive.google.com/drive/folders/1XoLu-tHHLEdukbdwntZBUjVLVNiWZRiY', 'icon' => 'bi-clipboard-data'),
        array('label' => 'Form 68 CPPOB', 'url' => 'https://drive.google.com/drive/folders/1RtZZ1N8x0ZDjCJTe01RO7VqM-7Uq0pP9', 'icon' => 'bi-ui-checks'),
        array('label' => 'Informasi IP CPPOB (Petunjuk E-Sert)', 'url' => 'https://bit.ly/Petunjuk-Esert', 'icon' => 'bi-link-45deg'),
        array('label' => 'Data Base Wasprod PO', 'url' => 'https://wasprodpangan.pom.go.id/portal/auth/login', 'icon' => 'bi-database-check'),
        array('label' => 'Pencabutan IP-CPPOB', 'url' => 'https://docs.google.com/spreadsheets/d/1HsolyiYoVmNkVEce_GOioItAE3BgWQHPy6MWFLtFA8k/edit?gid=1709874454#gid=1709874454', 'icon' => 'bi-x-octagon'),
        array('label' => 'Cek Cabut SNI', 'url' => 'https://pustan.kemenperin.go.id/List_SPPTSNI/index/206/35', 'icon' => 'bi-shield-exclamation'),
        array('label' => 'Revisi PK dan RAPK', 'url' => 'https://drive.google.com/drive/folders/1PtBI20gJuhnYNdh2HvPVisVQltVTMT09', 'icon' => 'bi-pencil-square'),
        array('label' => 'Manual IKU UPT (Folder Google Drive)', 'url' => 'https://drive.google.com/drive/folders/1r1Y-fXkYGzWDi0Vja3AqFcDkDkGiV9ga', 'icon' => 'bi-folder2-open'),
    );
    foreach ($tiles as $tile):
      $has_url = !empty($tile['url']);
    ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <a
          href="<?= $has_url ? html_escape($tile['url']) : '#' ?>"
          <?= $has_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?>
          class="tp-tile-btn"
        >
          <span class="tp-tile-icon"><i class="bi <?= html_escape($tile['icon']) ?>"></i></span>
          <span class="tp-tile-label"><?= html_escape($tile['label']) ?></span>
          <i class="bi <?= $has_url ? 'bi-box-arrow-up-right' : 'bi-chevron-right' ?> tp-tile-arrow"></i>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Bahan Sosialisasi ke Pelaku Usaha -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Bahan Sosialisasi ke Pelaku Usaha</h3>
  <div class="row g-2">
    <?php
    $sosialisasi_tiles = array(
        array('label' => 'Refreshment CPPOB / PMR', 'url' => 'https://drive.google.com/drive/u/0/folders/1ey5cZLN7gw7fhEnnlrG7nlFyJ8Jjcsyx', 'icon' => 'bi-easel'),
        array('label' => 'Aplikasi Informasi Nilai Gizi untuk UMK', 'url' => 'https://tabel-gizi.pom.go.id/site/about', 'icon' => 'bi-app-indicator'),
        array('label' => 'Registrasi Pangan Olahan', 'url' => 'https://standarpangan.pom.go.id/dokumen/peraturan/202x/Peraturan_Badan_Pengawas_Obat_dan_Makanan_Nomor_23_Tahun_2023_tentang_Registrasi_Pangan_Olahan.pdf', 'icon' => 'bi-card-checklist'),
        array('label' => 'Panduan Mutu CPPOB Pangan', 'url' => 'https://drive.google.com/drive/u/0/folders/1ANW9gaqonsSUmPcZ-zqeSyDSwQv1XdVQ', 'icon' => 'bi-book-half'),
        array('label' => 'Sosialisasi Bromat untuk Pelaku Usaha Produksi AMDK', 'url' => 'https://www.youtube.com/watch?v=E9Ri67pTpFw', 'icon' => 'bi-droplet'),
        array('label' => 'Sosialisasi IP CPPOB untuk Pelaku Usaha', 'url' => 'https://www.youtube.com/watch?v=u3n1Ioy3Zrg', 'icon' => 'bi-building'),
        array('label' => 'Batas Cemaran Mikroba pada Pangan', 'url' => 'https://jdih.pom.go.id/download/rule/845/13/2019/Batas%20Maksimal%20Cemaran%20Mikroba%20Dalam%20Pangan%20Olahan', 'icon' => 'bi-shield-check'),
        array('label' => 'Video Pembelajaran CPPOB', 'url' => 'https://drive.google.com/drive/folders/1aMlHFvwG5SepXPwoDEBrEsOwjZPTWJ1G', 'icon' => 'bi-play-circle'),
        array('label' => 'BTP', 'url' => 'https://jdih.pom.go.id/download/rule/848/11/2019/Bahan%20Tambahan%20Pangan', 'icon' => 'bi-easel'),
    );
    foreach ($sosialisasi_tiles as $tile):
      $has_url = !empty($tile['url']);
    ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <a
          href="<?= $has_url ? html_escape($tile['url']) : '#' ?>"
          <?= $has_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?>
          class="tp-tile-btn"
        >
          <span class="tp-tile-icon"><i class="bi <?= html_escape($tile['icon']) ?>"></i></span>
          <span class="tp-tile-label"><?= html_escape($tile['label']) ?></span>
          <i class="bi <?= $has_url ? 'bi-box-arrow-up-right' : 'bi-chevron-right' ?> tp-tile-arrow"></i>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  .tp-tile-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid var(--tp-border);
    border-radius: var(--tp-radius);
    background-color: var(--tp-bg);
    color: var(--tp-text);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    height: 100%;
    transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.15s ease;
  }

  .tp-tile-btn:hover {
    border-color: var(--tp-magenta);
    background-color: var(--tp-magenta-soft);
    color: var(--tp-magenta);
    transform: translateY(-1px);
  }

  .tp-tile-icon {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background-color: var(--tp-surface);
    border: 1px solid var(--tp-border);
    color: var(--tp-magenta);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
  }

  .tp-tile-label {
    flex: 1;
    line-height: 1.35;
  }

  .tp-tile-arrow {
    font-size: 12px;
    color: var(--tp-text-light);
    flex-shrink: 0;
  }

  .tp-tile-btn:hover .tp-tile-arrow {
    color: var(--tp-magenta);
  }
</style>
