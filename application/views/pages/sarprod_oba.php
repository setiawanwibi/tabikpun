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
      <a href="https://docs.google.com/spreadsheets/d/1eii4w3pkTo3g6-OhnzyKGl1LDLWT8KIt/edit?gid=2020803916#gid=2020803916" target="_blank" rel="noopener noreferrer" class="btn btn-tp-primary w-100 py-2" title="SARPROD OT 2025">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>INPUT SARPROD OT 2025
      </a>
    </div>
    <div class="col-sm-6">
      <a href="https://docs.google.com/spreadsheets/d/1iJWWwKn6VUBTZmQ5Eai-PRMTofnWTdu21N_AOXgrehc/edit?gid=2020803916#gid=2020803916" target="_blank" rel="noopener noreferrer" class="btn btn-tp-primary w-100 py-2" title="SARPROD OT 2026">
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
        array('label' => 'Target IKU (80%)', 'url' => 'https://docs.google.com/spreadsheets/u/0/d/1kGAQ-CdK6Klzxfy7TqAc6k_b9Ggvqgdv0Ras5ih_Q9I/htmlview#', 'icon' => 'bi-bullseye'),
        array('label' => 'Definisi Operasional IKU', 'url' => 'https://docs.google.com/document/d/1sSO_hUxYxjw2wBLaQv_7S8ZkDBOGaUIL/edit', 'icon' => 'bi-book'),
        array('label' => 'Juklak Pemeriksaan OT/SK', 'url' => 'https://drive.google.com/drive/folders/1KAADciCCAzmgesGdHQSs0Kk5Vx1Qi0kD', 'icon' => 'bi-journal-check'),
        array('label' => 'Pedoman TL OT/SK/Kos', 'url' => 'https://drive.google.com/drive/folders/1KAADciCCAzmgesGdHQSs0Kk5Vx1Qi0kD', 'icon' => 'bi-arrow-return-right'),
        array('label' => 'Materi Zoom', 'url' => 'https://drive.google.com/drive/folders/1NBeg3AqSkI3iQeWkMyw_52EIlcXN7jcc', 'icon' => 'bi-camera-video'),
        array('label' => 'Anrisk Pusat', 'url' => 'https://bit.ly/FileRencanaInspeksiTahun2025', 'icon' => 'bi-shield-check'),
        array('label' => 'Materi Pelatihan INSPEKTOR OBA', 'url' => 'https://drive.google.com/drive/folders/1PBbmr58g3FotDG-tuKthvN8a27wtZhWV', 'icon' => 'bi-easel'),
        array('label' => 'BAP Sarprod OBA', 'url' => 'https://drive.google.com/drive/folders/1ruohlpk0eA5ngErH6WUpczKyqTut4vnF', 'icon' => 'bi-file-earmark-text'),
        array('label' => 'e-book: Langkah Awal Memulai Usaha Obat Bahan Alam sampai Izin Edar', 'url' => 'https://pmpuotskk.pom.go.id/storage/informasipublik/Direktorat-PMPU-OTSKK-Langkah%20Awal%20Memulai%20Usaha%20Obat%20Bahan%20Alam%202026%20%287%20Mei%202026%29%20compress.pdf', 'icon' => 'bi-book-half'),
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
