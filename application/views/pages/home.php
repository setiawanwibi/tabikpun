<div class="tp-hero-banner text-center mb-4">
  <div class="tp-hero-content">
    <h1 class="tp-hero-title">Tabik Pun</h1>
    <p class="tp-hero-acronym">
      ca<span class="tp-acr tp-acr-t">T</span><span class="tp-acr tp-acr-a">A</span>tan
      <span class="tp-acr tp-acr-b">B</span>ukti
      <span class="tp-acr tp-acr-i">I</span>nspe<span class="tp-acr tp-acr-k">K</span>si &amp;
      <span class="tp-acr tp-acr-p">P</span>enyimpanan
      <span class="tp-acr tp-acr-u">U</span><span class="tp-acr tp-acr-n">N</span>ik
    </p>
    <p class="tp-hero-lead mx-auto mb-0">
      Pusat penyimpanan dan akses tautan Google Spreadsheet berisi data inspeksi, pengawasan, pemeriksaan, serta dokumentasi kegiatan berdasarkan kategori dan program kerja.
    </p>
  </div>
</div>

<!-- Coverflow / Peek Gallery -->
<div class="tp-gallery-shell mb-5" id="tpGalleryShell">
  <div class="tp-coverflow-stage">
    <button type="button" class="tp-cf-side tp-cf-prev" id="tpCfPrevBtn" aria-label="Foto Sebelumnya">
      <img id="tpCfPrevImg" src="<?= base_url('assets/images/gallery/gallery-8.jpg') ?>" alt="Sebelumnya">
    </button>

    <div class="tp-cf-main">
      <img id="tpCfMainImg" src="<?= base_url('assets/images/gallery/gallery-1.jpg') ?>" alt="Dokumentasi TABIK PUN">
      <div class="tp-gallery-counter" id="tpGalleryCounter">01 / 08</div>
      <button class="tp-gallery-nav tp-gallery-prev" type="button" id="tpArrowPrev" aria-label="Sebelumnya">
        <i class="bi bi-chevron-left"></i>
      </button>
      <button class="tp-gallery-nav tp-gallery-next" type="button" id="tpArrowNext" aria-label="Berikutnya">
        <i class="bi bi-chevron-right"></i>
      </button>
    </div>

    <button type="button" class="tp-cf-side tp-cf-next" id="tpCfNextBtn" aria-label="Foto Berikutnya">
      <img id="tpCfNextImg" src="<?= base_url('assets/images/gallery/gallery-2.jpg') ?>" alt="Berikutnya">
    </button>
  </div>

  <!-- Thumbnail Strip -->
  <div class="tp-gallery-thumbs" id="tpGalleryThumbs">
    <?php for ($i = 1; $i <= 8; $i++): ?>
      <button
        type="button"
        class="tp-gallery-thumb <?= $i === 1 ? 'active' : '' ?>"
        data-index="<?= $i - 1 ?>"
        aria-label="Foto <?= $i ?>"
      >
        <img src="<?= base_url('assets/images/gallery/gallery-' . $i . '.jpg') ?>" alt="Thumbnail <?= $i ?>">
      </button>
    <?php endfor; ?>
  </div>
</div>

<!-- Editorial Quote -->
<div class="tp-panel" style="border-left: 3px solid var(--tp-magenta);">
  <div class="tp-category-eyebrow mb-2">We Are The Team</div>
  <blockquote class="mb-2" style="font-size: 18px; font-weight: 600; line-height: 1.5; color: var(--tp-text);">
    &ldquo;Kalau kerja sendiri terasa berat, yakinlah dengan kerja sama maka akan terasa ramai.....&rdquo;
  </blockquote>
  <div class="text-muted" style="font-size: 13px;">&mdash; Ir. Lies Hartono, Motivator</div>
</div>

<style>
  .tp-hero-banner {
    position: relative;
    overflow: hidden;
    border-radius: 14px;
    padding: 40px 24px;
    background: linear-gradient(135deg, #1e293b 0%, #312e81 55%, #831843 100%);
    color: #ffffff;
    box-shadow: var(--tp-shadow-md);
  }

  .tp-hero-banner::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('<?= base_url('assets/images/bg-login.jpg') ?>') center center / cover no-repeat;
    opacity: 0.22;
    z-index: 0;
    pointer-events: none;
  }

  .tp-hero-content {
    position: relative;
    z-index: 1;
  }

  .tp-hero-title {
    font-size: clamp(1.9rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
    color: #ffffff;
  }

  .tp-hero-acronym {
    font-size: clamp(1.05rem, 2vw, 1.35rem);
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 12px;
    letter-spacing: 0.01em;
  }

  .tp-acr {
    font-weight: 800;
    padding: 0 1px;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.35);
  }

  .tp-acr-t { color: #fb7185; }
  .tp-acr-a { color: #fbbf24; }
  .tp-acr-b { color: #facc15; }
  .tp-acr-i { color: #60a5fa; }
  .tp-acr-k { color: #e879f9; }
  .tp-acr-p { color: #22d3ee; }
  .tp-acr-u { color: #f87171; }
  .tp-acr-n { color: #818cf8; }

  .tp-hero-lead {
    max-width: 680px;
    font-size: 13.5px;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.78);
  }

  .tp-gallery-shell {
    background: var(--tp-surface);
    border: 1px solid var(--tp-border);
    border-radius: var(--tp-radius);
    padding: 16px;
  }

  .tp-coverflow-stage {
    display: grid;
    grid-template-columns: 1fr 2.6fr 1fr;
    align-items: center;
    gap: 14px;
  }

  .tp-cf-side {
    padding: 0;
    border: 1px solid var(--tp-border);
    border-radius: 6px;
    overflow: hidden;
    background: var(--tp-bg);
    cursor: pointer;
    opacity: 0.55;
    transform: scale(0.92);
    transition: opacity 0.3s ease, transform 0.3s ease, border-color 0.3s ease;
    height: 260px;
  }

  .tp-cf-side:hover {
    opacity: 0.85;
    transform: scale(0.96);
    border-color: var(--tp-magenta);
  }

  .tp-cf-side img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .tp-cf-main {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--tp-border);
    background: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .tp-cf-main img {
    width: 100%;
    height: auto;
    max-height: 440px;
    object-fit: contain;
    display: block;
    transition: opacity 0.25s ease;
  }

  @media (max-width: 991.98px) {
    .tp-coverflow-stage { grid-template-columns: 1fr; }
    .tp-cf-side { display: none; }
  }

  .tp-gallery-counter {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(15, 23, 42, 0.72);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.06em;
    padding: 4px 10px;
    border-radius: 4px;
    z-index: 5;
  }

  .tp-gallery-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(15, 23, 42, 0.55);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 5;
    transition: background-color 0.2s ease, border-color 0.2s ease;
  }

  .tp-gallery-nav:hover {
    background: var(--tp-magenta);
    border-color: var(--tp-magenta);
  }

  .tp-gallery-prev { left: 12px; }
  .tp-gallery-next { right: 12px; }

  .tp-gallery-thumbs {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 8px;
    margin-top: 14px;
  }

  @media (max-width: 767.98px) {
    .tp-gallery-thumbs { grid-template-columns: repeat(4, 1fr); }
  }

  .tp-gallery-thumb {
    padding: 0;
    border: 2px solid transparent;
    border-radius: 5px;
    overflow: hidden;
    background: none;
    cursor: pointer;
    opacity: 0.6;
    transition: opacity 0.2s ease, border-color 0.2s ease;
  }

  .tp-gallery-thumb:hover,
  .tp-gallery-thumb.active {
    opacity: 1;
    border-color: var(--tp-magenta);
  }

  .tp-gallery-thumb img {
    width: 100%;
    height: 54px;
    object-fit: cover;
    display: block;
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var images = [
    <?php for ($i = 1; $i <= 8; $i++): ?>
      "<?= base_url('assets/images/gallery/gallery-' . $i . '.jpg') ?>"<?= $i < 8 ? ',' : '' ?>
    <?php endfor; ?>
  ];

  var current = 0;
  var total = images.length;
  var mainImg = document.getElementById('tpCfMainImg');
  var prevImg = document.getElementById('tpCfPrevImg');
  var nextImg = document.getElementById('tpCfNextImg');
  var counter = document.getElementById('tpGalleryCounter');
  var thumbs = document.querySelectorAll('.tp-gallery-thumb');
  var shell = document.getElementById('tpGalleryShell');

  function renderGallery(idx) {
    current = (idx + total) % total;
    var prevIdx = (current - 1 + total) % total;
    var nextIdx = (current + 1) % total;

    mainImg.src = images[current];
    prevImg.src = images[prevIdx];
    nextImg.src = images[nextIdx];
    counter.textContent = String(current + 1).padStart(2, '0') + ' / 08';

    thumbs.forEach(function (t, i) {
      t.classList.toggle('active', i === current);
    });
  }

  document.getElementById('tpArrowPrev').addEventListener('click', function () { renderGallery(current - 1); });
  document.getElementById('tpArrowNext').addEventListener('click', function () { renderGallery(current + 1); });
  document.getElementById('tpCfPrevBtn').addEventListener('click', function () { renderGallery(current - 1); });
  document.getElementById('tpCfNextBtn').addEventListener('click', function () { renderGallery(current + 1); });

  thumbs.forEach(function (t) {
    t.addEventListener('click', function () {
      renderGallery(parseInt(this.getAttribute('data-index'), 10));
    });
  });

  var timer = setInterval(function () { renderGallery(current + 1); }, 3500);
  shell.addEventListener('mouseenter', function () { clearInterval(timer); });
  shell.addEventListener('mouseleave', function () {
    timer = setInterval(function () { renderGallery(current + 1); }, 3500);
  });
});
</script>
