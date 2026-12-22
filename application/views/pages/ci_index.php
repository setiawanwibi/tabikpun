<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Competency &amp; Innovation</div>
  <h2 class="tp-editorial-title">Sistem Mutu ISO 9001</h2>
  <p class="tp-editorial-lead">
    Halaman informasi dan tautan Sistem Mutu ISO 9001 pada program Competency &amp; Innovation.
  </p>
</div>

<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Dokumen &amp; Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Dokumen Inspeksi dapat diakses melalui SALDOMU', 'url' => 'https://bpomlampung.net/aplikasi-ku/aplikasi/saldomu', 'icon' => 'bi-journal-check'),
        array('label' => 'Sertifikat QMS', 'url' => 'https://qms.pom.go.id/sertifikat-iso-balai-besar-dan-balai-pom-2018/06-balai-besar-pom-di-bandar-lampung', 'icon' => 'bi-award'),
        array('label' => 'SOP Makro Inspeksi Sarana Produksi dan Distribusi', 'url' => 'https://drive.google.com/file/d/175Vfg-QeidkTvSWtblcIf3RsyZMPSOsB/view', 'icon' => 'bi-file-earmark-text'),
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

<!-- Sistem Mutu ISO 37001 -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Sistem Mutu ISO 37001</h3>
  <div class="row g-2">
    <?php
    $iso37001_tiles = array(
        array('label' => 'Dapat diakses melalui INTEGRITAS BBPOM', 'url' => 'https://sites.google.com/mti.gadjahmada.edu/integritas-bbpomlampung/', 'icon' => 'bi-shield-check'),
    );
    foreach ($iso37001_tiles as $tile):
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
    border-color: var(--tp-accent);
    background-color: var(--tp-surface);
    color: var(--tp-accent);
    transform: translateY(-1px);
  }

  .tp-tile-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: var(--tp-radius);
    background-color: var(--tp-accent-soft);
    color: var(--tp-accent);
    flex-shrink: 0;
    font-size: 14px;
  }

  .tp-tile-label {
    flex: 1;
    line-height: 1.3;
  }

  .tp-tile-arrow {
    color: var(--tp-muted);
    font-size: 12px;
    flex-shrink: 0;
  }
</style>
