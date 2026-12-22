<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses / Sarana Distribusi</div>
  <h2 class="tp-editorial-title">Distribusi Obat dan Makanan</h2>
  <p class="tp-editorial-lead">
    Informasi dan tautan pengawasan Sarana Distribusi Obat dan Makanan.
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Tautan Utama</h3>
  <div class="d-flex flex-wrap gap-2">
    <?php
    $actions = array(
        array('label' => 'Link Data Base Pengawasan Peredaran pangan (Pusat)', 'url' => 'https://docs.google.com/spreadsheets/d/1kQYWlZXHXxeXCvrj7Xay590sZTvzAPe7/edit?gid=600797495#gid=600797495'),
        array('label' => 'Data Pemeriksaan Sarana Distribusi 2025', 'url' => 'https://docs.google.com/spreadsheets/d/1EcryuGtzFJ21c_JnSFTVUsXwcZuEcMpM/edit?gid=549911851#gid=549911851'),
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
