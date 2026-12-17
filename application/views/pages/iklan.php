<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses</div>
  <h2 class="tp-editorial-title">Iklan</h2>
  <p class="tp-editorial-lead">
    Catatan bukti inspeksi, regulasi pengawasan iklan, serta tautan input data pengawasan Iklan.
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Input Data Pengawasan Iklan</h3>
  <div style="max-width: 360px;">
    <a href="#" class="btn btn-tp-primary w-100 py-2" title="Menunggu URL Google Sites">
      <i class="bi bi-file-earmark-spreadsheet me-1"></i>Input Iklan
    </a>
  </div>
</div>

<!-- Grid Kotak-Kotak Regulasi & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Regulasi &amp; Dokumen Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Regulasi Iklan OBA, SK dan Q', 'icon' => 'bi-journal-text'),
        array('label' => 'Regulasi Iklan Kosmetik', 'icon' => 'bi-journal-text'),
        array('label' => 'Regulasi Iklan Pangan', 'icon' => 'bi-journal-text'),
        array('label' => 'Regulasi Iklan Obat', 'icon' => 'bi-journal-text'),
        array('label' => 'Manual IKU awal 2025', 'icon' => 'bi-book'),
        array('label' => 'IKU sesuai desk Renstra', 'icon' => 'bi-bullseye'),
        array('label' => 'RHPK Iklan 2025', 'icon' => 'bi-file-earmark-spreadsheet'),
    );
    foreach ($tiles as $tile):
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

  .tp-tile-label { flex: 1; line-height: 1.35; }
  .tp-tile-arrow { font-size: 12px; color: var(--tp-text-light); flex-shrink: 0; }
  .tp-tile-btn:hover .tp-tile-arrow { color: var(--tp-magenta); }
</style>
