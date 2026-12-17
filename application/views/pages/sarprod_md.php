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
        'Realisasi 2024',
        'Realisasi 2025',
        'Realisasi 2026',
        'Target Sertifikasi',
        'Sampel TMS',
    );
    foreach ($primary_buttons as $btn):
    ?>
      <div class="col-6 col-md-4 col-lg">
        <a href="#" class="btn btn-tp-primary w-100 py-2 text-center" title="Menunggu URL Google Sites">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i><?= html_escape($btn) ?>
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
        array('label' => 'Definisi Operasional', 'url' => NULL, 'icon' => 'bi-book'),
        array('label' => 'Target IKU', 'url' => NULL, 'icon' => 'bi-bullseye'),
        array('label' => 'Target Kuanti & Kualitatif FORTIFIKASI (8 Juli 2026)', 'url' => NULL, 'icon' => 'bi-bar-chart'),
        array('label' => 'Portal Data Base Wasprod 2026', 'url' => NULL, 'icon' => 'bi-database'),
        array('label' => 'DO Lengkap', 'url' => NULL, 'icon' => 'bi-file-text'),
        array('label' => 'Pedoman Pemeriksaan MD', 'url' => NULL, 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman Pemeriksaan SPP-IRT', 'url' => NULL, 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman CPPOB Kemenperind', 'url' => NULL, 'icon' => 'bi-journal-bookmark'),
        array('label' => 'Pedoman Tindak Lanjut', 'url' => NULL, 'icon' => 'bi-arrow-return-right'),
        array('label' => 'Template Surat Tindak Lanjut (TL)', 'url' => NULL, 'icon' => 'bi-envelope-paper'),
        array('label' => 'Perusahaan yang sudah IP CPPOB', 'url' => NULL, 'icon' => 'bi-building-check'),
        array('label' => 'Kontak CPPOB', 'url' => NULL, 'icon' => 'bi-person-lines-fill'),
        array('label' => 'RAPK Target', 'url' => NULL, 'icon' => 'bi-graph-up'),
        array('label' => 'Template Dokumen Audit', 'url' => NULL, 'icon' => 'bi-clipboard-data'),
        array('label' => 'Form 68 CPPOB', 'url' => NULL, 'icon' => 'bi-ui-checks'),
        array('label' => 'Informasi IP CPPOB (Petunjuk E-Sert)', 'url' => 'https://bit.ly/Petunjuk-Esert', 'icon' => 'bi-link-45deg'),
        array('label' => 'Data Base Wasprod PO', 'url' => NULL, 'icon' => 'bi-database-check'),
        array('label' => 'Pencabutan IP-CPPOB', 'url' => NULL, 'icon' => 'bi-x-octagon'),
        array('label' => 'Cek Cabut SNI', 'url' => NULL, 'icon' => 'bi-shield-exclamation'),
        array('label' => 'Revisi PK dan RAPK', 'url' => NULL, 'icon' => 'bi-pencil-square'),
        array('label' => 'Manual IKU UPT (Folder Google Drive)', 'url' => 'https://drive.google.com/drive/folders/1r1Y-fXkYGzWDI0VjJa3AqFcDkDKGiV9ga?usp=sharing', 'icon' => 'bi-folder2-open'),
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
        array('label' => 'Refreshment CPPOB / PMR', 'icon' => 'bi-easel'),
        array('label' => 'Aplikasi Informasi Nilai Gizi untuk UMK', 'icon' => 'bi-app-indicator'),
        array('label' => 'Registrasi Pangan Olahan', 'icon' => 'bi-card-checklist'),
        array('label' => 'Panduan Mutu CPPOB Pangan', 'icon' => 'bi-book-half'),
        array('label' => 'Sosialisasi Bromat untuk Pelaku Usaha Produksi AMDK', 'icon' => 'bi-droplet'),
        array('label' => 'Sosialisasi IP CPPOB untuk Pelaku Usaha', 'icon' => 'bi-building'),
        array('label' => 'Batas Cemaran Mikroba pada Pangan', 'icon' => 'bi-shield-check'),
        array('label' => 'Video Pembelajaran CPPOB', 'icon' => 'bi-play-circle'),
        array('label' => 'BTP', 'icon' => 'bi-flask'),
    );
    foreach ($sosialisasi_tiles as $tile):
    ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <a href="#" title="Menunggu URL Google Sites" class="tp-tile-btn">
          <span class="tp-tile-icon"><i class="bi <?= html_escape($tile['icon']) ?>"></i></span>
          <span class="tp-tile-label"><?= html_escape($tile['label']) ?></span>
          <i class="bi bi-chevron-right tp-tile-arrow"></i>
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
