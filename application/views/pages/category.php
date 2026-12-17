<div class="tp-editorial-header">
  <div class="tp-category-eyebrow"><?= html_escape($eyebrow) ?></div>
  <h2 class="tp-editorial-title"><?= html_escape($page_title) ?></h2>
  <p class="tp-editorial-lead"><?= html_escape($lead) ?></p>
</div>

<?php if (!empty($actions) && is_array($actions)): ?>
  <div class="tp-panel">
    <h3 class="tp-panel-title">Tautan Google Spreadsheet &amp; Input Data</h3>
    <div class="d-grid gap-2 mb-3" style="max-width: 480px;">
      <?php foreach ($actions as $act): ?>
        <?php if (!empty($act['url'])): ?>
          <a href="<?= html_escape($act['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-tp-primary py-2">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i><?= html_escape($act['label']) ?>
          </a>
        <?php else: ?>
          <a href="#" class="btn btn-tp-primary py-2" title="Menunggu URL Google Sites">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i><?= html_escape($act['label']) ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <div class="tp-migration-notice">
      <strong><i class="bi bi-info-circle me-1"></i> Catatan Migrasi URL:</strong>
      Tombol di atas sudah mengikuti struktur 100% halaman asli. Silakan tempelkan URL Google Spreadsheet masing-masing jika sudah siap.
    </div>
  </div>
<?php elseif (!empty($tiles) && is_array($tiles)): ?>
  <div class="tp-panel">
    <h3 class="tp-panel-title">Dokumen &amp; Tautan Referensi</h3>
    <div class="row g-2">
      <?php foreach ($tiles as $tile): ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <a href="<?= !empty($tile['url']) ? html_escape($tile['url']) : '#' ?>" <?= !empty($tile['url']) ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?> class="tp-tile-btn">
            <span class="tp-tile-icon"><i class="bi <?= html_escape($tile['icon'] ?? 'bi-link-45deg') ?>"></i></span>
            <span class="tp-tile-label"><?= html_escape($tile['label']) ?></span>
            <i class="bi bi-chevron-right tp-tile-arrow"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <style>
    .tp-tile-btn { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid var(--tp-border); border-radius: var(--tp-radius); background-color: var(--tp-bg); color: var(--tp-text); text-decoration: none; font-size: 13px; font-weight: 500; height: 100%; transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.15s ease; }
    .tp-tile-btn:hover { border-color: var(--tp-magenta); background-color: var(--tp-magenta-soft); color: var(--tp-magenta); transform: translateY(-1px); }
    .tp-tile-icon { width: 32px; height: 32px; border-radius: 6px; background-color: var(--tp-surface); border: 1px solid var(--tp-border); color: var(--tp-magenta); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 14px; }
    .tp-tile-label { flex: 1; line-height: 1.35; }
    .tp-tile-arrow { font-size: 12px; color: var(--tp-text-light); flex-shrink: 0; }
    .tp-tile-btn:hover .tp-tile-arrow { color: var(--tp-magenta); }
  </style>
<?php else: ?>
  <div class="tp-panel">
    <h3 class="tp-panel-title">Tautan Google Spreadsheet &amp; Dokumentasi</h3>
    <?php if (!empty($spreadsheet_url)): ?>
      <a href="<?= html_escape($spreadsheet_url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-tp-primary">
        <i class="bi bi-box-arrow-up-right me-2"></i>Buka Google Spreadsheet
      </a>
    <?php else: ?>
      <div class="tp-migration-notice mb-3">
        <strong><i class="bi bi-link-45deg me-1"></i> Kebutuhan Migrasi:</strong>
        URL Google Spreadsheet, deskripsi detail, gambar, dan QR Code untuk kategori
        <strong><?= html_escape($page_title) ?></strong> akan diisi dari Google Sites TABIK PUN asli.
      </div>
      <button type="button" class="btn btn-tp-outline" disabled>
        <i class="bi bi-box-arrow-up-right me-2"></i>Buka Spreadsheet (Menunggu Migrasi URL)
      </button>
    <?php endif; ?>
  </div>
<?php endif; ?>
