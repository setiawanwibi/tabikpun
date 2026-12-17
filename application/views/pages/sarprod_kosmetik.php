<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses / Sarana Produksi</div>
  <h2 class="tp-editorial-title">IKU SARANA PRODUKSI KOSMETIK</h2>
  <p class="tp-editorial-lead">
    Definisi Operasional IKU &bull; Target Pemeriksaan sarana Produksi Kosmetik adalah 3 sarana pada tahun 2025.
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Input Data Sarprod Kosmetik</h3>
  <div style="max-width: 460px;">
    <a href="#" class="btn btn-tp-primary w-100 py-2" title="Menunggu URL Google Sites">
      <i class="bi bi-file-earmark-spreadsheet me-1"></i>INPUT SARANA PRODUKSI KOSMETIK 2025 &amp; 2026
    </a>
  </div>
</div>

<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Pedoman &amp; Form Pemeriksaan</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Pedoman CPKB', 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman CPKB (yang lama)', 'icon' => 'bi-journal-bookmark'),
        array('label' => 'Pedoman Pengawasan Kosmetik', 'icon' => 'bi-shield-check'),
        array('label' => 'Pedoman TL OT/SK/Kos', 'icon' => 'bi-arrow-return-right'),
        array('label' => 'Form Pemeriksaan Sarprod Kosmetik', 'icon' => 'bi-ui-checks'),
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
