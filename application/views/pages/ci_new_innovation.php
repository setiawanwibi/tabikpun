<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Competency &amp; Innovation</div>
  <h2 class="tp-editorial-title">New Innovation</h2>
  <p class="tp-editorial-lead">
    Kumpulan inovasi layanan dan sistem informasi BBPOM.
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Tautan Utama</h3>
  <div class="d-flex flex-wrap gap-2">
    <?php
    $actions = array(
        // Tambahkan tombol utama di sini, contoh:
        // array('label' => 'Buka Spreadsheet', 'url' => 'https://...'),
        array('label' => 'Buka Spreadsheet', 'url' => NULL),
    );
    foreach ($actions as $act):
      $has_url = !empty($act['url']);
    ?>
      <a
        href="<?= $has_url ? html_escape($act['url']) : '#' ?>"
        <?= $has_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?>
        class="btn btn-tp-primary py-2"
      >
        <i class="bi bi-file-earmark-spreadsheet me-1"></i><?= html_escape($act['label']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Dokumen &amp; Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Sikam', 'url' => NULL, 'icon' => 'bi-globe'),
        array('label' => 'Tabik pun', 'url' => NULL, 'icon' => 'bi-window-desktop'),
        array('label' => 'Klinik CAPA', 'url' => NULL, 'icon' => 'bi-hospital'),
        array('label' => 'Sakai Sambaian', 'url' => NULL, 'icon' => 'bi-chat-dots'),
        array('label' => 'Ngupi Pai', 'url' => NULL, 'icon' => 'bi-cup-hot'),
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
    <?php if (empty($tiles)): ?>
      <div class="col-12">
        <p class="text-muted small mb-0">Belum ada tautan dokumen/referensi yang ditambahkan.</p>
      </div>
    <?php endif; ?>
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