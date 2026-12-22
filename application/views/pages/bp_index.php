<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Portal Internal</div>
  <h2 class="tp-editorial-title">Bisnis Proses</h2>
  <p class="tp-editorial-lead">
    Ini loh tugas-tugas Pokok kita. Kerjaan kita ya ini....<br>
    Gass .....
  </p>
</div>

<div class="row g-3">
  <!-- Kolom Kiri: Tautan DO -->
  <div class="col-lg-7">
    <div class="tp-panel h-100">
      <h3 class="tp-panel-title">Definisi Operasional (DO)</h3>
      <?php
      $do_url = 'https://docs.google.com/spreadsheets/d/1vsgPvDCy2cfTfcNul3EQvDUTAvRKODUT6uEs-kEY-XA/edit?gid=410749251#gid=410749251'; // Isi dengan URL Google Sites / Drive untuk DO 2026
      $has_do_url = !empty($do_url);
      ?>
      <a
        href="<?= $has_do_url ? html_escape($do_url) : '#' ?>"
        <?= $has_do_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Google Sites"' ?>
        class="btn btn-tp-primary py-2"
      >
        <i class="bi bi-file-earmark-text me-1"></i>Definisi Operasional (DO) dari masing-masing Rincian Output pada tahun 2026
      </a>
    </div>
  </div>

  <!-- Kolom Kanan: Sakai Sambaian -->
  <div class="col-lg-5">
    <div class="tp-panel h-100">
      <h3 class="tp-panel-title">SAKAI SAMBAIAN</h3>
      <p class="small mb-2">
        <strong style="color: var(--tp-magenta);">ScAn Kirim PerbAIkan &amp; SAMpaikan PenilAIAN</strong><br>
        <span class="text-muted">Solusi kirim CAPA &bull; Gratifikasi No, Integritas Yes</span>
      </p>
      <?php
      $sakai_url = 'https://sites.google.com/view/klinik-capa/sakai-sambaian'; // Isi dengan URL Sakai Sambaian jika ada
      $has_sakai_url = !empty($sakai_url);
      ?>
      <a
        href="<?= $has_sakai_url ? html_escape($sakai_url) : '#' ?>"
        <?= $has_sakai_url ? 'target="_blank" rel="noopener noreferrer"' : 'title="Menunggu URL Sakai Sambaian"' ?>
        class="btn btn-sm btn-outline-secondary"
      >
        <i class="bi bi-qr-code me-1"></i>Buka Sakai Sambaian
      </a>
    </div>
  </div>
</div>
