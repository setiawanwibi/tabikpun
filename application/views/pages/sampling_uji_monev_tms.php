<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Bisnis Proses</div>
  <h2 class="tp-editorial-title">SAMPLING &amp; MONEV SAMPEL TMS</h2>
  <p class="tp-editorial-lead">
    Pemantauan Sampling, Pengujian dan Tindaklanjut hasil Pengujian TMS
  </p>
</div>

<!-- Input Utama -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Tautan Utama</h3>
  <div class="d-flex flex-wrap gap-2">
    <?php
    $actions = array(
        array('label' => 'Renlak Sampling Pangan 2025 dan Renlak 2026', 'url' => 'https://drive.google.com/drive/folders/1h1kP3kmYbJwF9Ixo3N9xnJrxgLYb3UFG'),
        array('label' => 'SAMPLING 2026', 'url' => 'https://drive.google.com/drive/folders/1xTIZIDO079881OTPYGF1_cqQwZlkpEc9'),
        array('label' => 'Monev Sampel TMS', 'url' => 'https://docs.google.com/spreadsheets/d/1nBcQxwJ6tl1VvvhEIQNBawnOUwbb9-pFQBdqBkAHzac/edit?gid=400673562#gid=400673562'),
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
