<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses / Sarana Produksi</div>
  <h2 class="tp-editorial-title">IKU SARANA PRODUKSI OT (Sarprod OBA)</h2>
  <p class="tp-editorial-lead">
    Target IKU pemeriksaan tahun 2025 yaitu 80% &bull; Target Pemeriksaan Obat Tradisional: UKOT (1), UMOT (1).
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Input Data Sarprod OBA</h3>
  <div class="row g-2" style="max-width: 560px;">
    <div class="col-sm-6">
      <a href="#" class="btn btn-tp-primary w-100 py-2" title="Menunggu URL Google Sites">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>INPUT SARPROD OT 2025
      </a>
    </div>
    <div class="col-sm-6">
      <a href="#" class="btn btn-tp-primary w-100 py-2" title="Menunggu URL Google Sites">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>INPUT SARPROD OBA 2026
      </a>
    </div>
  </div>
</div>

<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Dokumen, Pedoman &amp; Materi Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Target IKU (80%)', 'icon' => 'bi-bullseye'),
        array('label' => 'Definisi Operasional IKU', 'icon' => 'bi-book'),
        array('label' => 'Juklak Pemeriksaan OT/SK', 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman TL OT/SK/Kos', 'icon' => 'bi-arrow-return-right'),
        array('label' => 'Materi Zoom', 'icon' => 'bi-camera-video'),
        array('label' => 'Anrisk Pusat', 'icon' => 'bi-shield-check'),
        array('label' => 'Materi Pelatihan INSPEKTOR OBA', 'icon' => 'bi-easel'),
        array('label' => 'BAP Sarprod OBA', 'icon' => 'bi-file-earmark-text'),
        array('label' => 'e-book: Langkah Awal Memulai Usaha Obat Bahan Alam sampai Izin Edar', 'icon' => 'bi-book-half'),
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
