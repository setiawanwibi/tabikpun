<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Competency &amp; Innovation</div>
  <h2 class="tp-editorial-title">Riwayat &amp; Rencana Pelatihan</h2>
  <p class="tp-editorial-lead">
    Informasi riwayat, rencana pelatihan, AKPK, dan Library of Competency.
  </p>
</div>

<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Dokumen &amp; Referensi</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => 'Riwayat dan Rencana Pelatihan', 'url' => 'https://docs.google.com/spreadsheets/d/1JIFDfOvM__NwrLiE5Rok9C5tWe7Ry_xdVI5gDsoR5M0/edit?gid=2061541549#gid=2061541549', 'icon' => 'bi-calendar-check'),
        array('label' => 'AKPK', 'url' => 'https://docs.google.com/spreadsheets/d/1DBPTnPWGYow0CGv2wPswlsmdeziPbKIBsTsAGyXCqIU/edit?gid=2077128345#gid=2077128345', 'icon' => 'bi-clipboard-data'),
        array('label' => 'Library of Competency', 'url' => 'https://docs.google.com/spreadsheets/d/1YqcMfcTBst8L5TLMG-xtthNg0GKyr-s7j6ZT17e8zhA/edit?gid=0#gid=0', 'icon' => 'bi-collection'),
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