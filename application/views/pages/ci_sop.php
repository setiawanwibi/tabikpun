<div class="tp-editorial-header">
  <div class="tp-category-eyebrow">Competency &amp; Innovation</div>
  <h2 class="tp-editorial-title">SOP Makro</h2>
  <p class="tp-editorial-lead">
    SOP Makro merupakan prosedur level 2 yang diterbitkan oleh BPOM dalam rangka pelaksanaan sistem manajemen POM terintegrasi.
  </p>
</div>

<!-- Grid Kotak-Kotak Dokumen & Referensi -->
<div class="tp-panel">
  <h3 class="tp-panel-title">Daftar SOP Makro</h3>
  <div class="row g-2">
    <?php
    $tiles = array(
        array('label' => '1. POM-02.01/CFM.01/SOP.02. Pembekuan, Pembatalan atau Pencabutan terhadap Izin atau Perizinan Berusaha Untuk Menunjang Kegiatan Usaha Subsektor Obat dan Makanan', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '2. POM-03.01/CFM.01/SOP.01. Pengawasan Sarana/Fasilitas Produksi, Distribusi Sediaan Farmasi dan Pangan Olahan dan Pelayanan Kefarmasian serta Fasilitas Khusus Lainnya', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '3. POM-03.02/CFM.01/SOP.01. Sampling dan Pengujian Sediaan Farmasi dan Pangan Olahan serta Tindak Lanjutnya', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '4. POM-03.02/CFM.02/SOP.01. Surveilan Keamanan Obat, Obat Bahan Alam, Suplemen Kesehatan, Kosmetik, dan Obat Kuasi serta Tindak Lanjutnya', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '5. POM-03.02/CFM.02/SOP.02. Penanganan Obat Palsu dan/atau Diduga Palsu', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '6. POM-03.02/CFM.03/SOP.02. Penanganan Kejadian Luar Biasa Keracunan Pangan', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '7. POM-03.03/CFM.01/SOP.01. Pengawasan Iklan Obat, Obat Bahan Alam, Obat Kuasi, dan Suplemen Kesehatan Sebelum Dipublikasikan', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '8. POM-03.03/CFM.01/SOP.02. Pengawasan Promosi/Iklan dan Penandaan/Label Obat dan Makanan Sesudah Dipublikasikan/Diedarkan', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
        array('label' => '9. POM-03.04/CFM.01/SOP.01. Pengawasan Penandaan/Label Produk Tembakau dan Rokok Elektronik', 'url' => 'https://siasn.pom.go.id/login', 'icon' => 'bi-file-earmark-pdf'),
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
