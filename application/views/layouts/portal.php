<?php
$active = isset($active_menu) ? $active_menu : '';
$bisnis_proses_items = array(
    'sarana-distribusi', 'distribusi-obat', 'distribusi-pangan', 'distribusi-kosmetik', 'distribusi-oba-sk',
    'sarprod-md', 'sarprod-oba', 'sarprod-kosmetik',
    'sampling-uji-monev-tms', 'tl-sampel-tms', 'temuan-produk', 'iklan',
    'sppg', 'pendampingan-haccp-sppg', 'klb', 'tembakau', 'cesium-137', 'tl-pengaduan', 'dak', 'iku-tl', 'monev-email'
);
$ci_items = array('competency-innovation', 'ci-sop', 'ci-pelatihan', 'ci-new-innovation');
$program_review_items = array('money-bulanan', 'system-audit', 'document-review', 'management-review');
$is_bp_open = in_array($active, $bisnis_proses_items, TRUE);
$is_ci_open = in_array($active, $ci_items, TRUE);
$is_pr_open = in_array($active, $program_review_items, TRUE);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= html_escape($page_title) ?> &mdash; TABIK PUN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/tabikpun.css') ?>" rel="stylesheet">
</head>
<body>
  <div class="tp-backdrop" id="tpBackdrop"></div>

  <div class="tp-wrapper">
    <aside class="tp-sidebar" aria-label="Navigasi Utama">
      <div class="tp-sidebar-brand">
        <a href="<?= site_url('home') ?>" class="tp-brand-link">
          <img src="<?= base_url('assets/images/logo-tabikpun.svg') ?>" alt="Logo TABIK PUN" width="34" height="34" style="border-radius: 8px; flex-shrink: 0;">
          <div class="tp-brand-text">
            <span class="tp-brand-title">TABIK PUN</span>
            <span class="tp-brand-sub">Portal Internal BPOM</span>
          </div>
        </a>
      </div>

      <nav class="tp-sidebar-nav">
        <div class="tp-nav-section-label">Menu Utama</div>
        <ul class="tp-nav-list">
          <li class="tp-nav-item">
            <a href="<?= site_url('home') ?>" class="tp-nav-link <?= $active === 'home' ? 'active' : '' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-house tp-nav-icon"></i><span>Home</span></span>
            </a>
          </li>
          <li class="tp-nav-item">
            <a href="<?= site_url('renlak') ?>" class="tp-nav-link <?= $active === 'renlak' ? 'active' : '' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-journal-text tp-nav-icon"></i><span>Renlak</span></span>
            </a>
          </li>

          <!-- Bisnis Proses -->
          <li class="tp-nav-item">
            <a class="tp-nav-link" data-bs-toggle="collapse" href="#menuBisnisProses" role="button" aria-expanded="<?= $is_bp_open ? 'true' : 'false' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-diagram-3 tp-nav-icon"></i><span>Bisnis Proses</span></span>
              <i class="bi bi-chevron-right tp-nav-chevron"></i>
            </a>
            <ul class="collapse <?= $is_bp_open ? 'show' : '' ?> tp-submenu" id="menuBisnisProses">
              <li class="tp-nav-item">
                <a class="tp-nav-link" data-bs-toggle="collapse" href="#menuSaranaDistribusi" role="button" aria-expanded="<?= in_array($active, array('sarana-distribusi','distribusi-obat','distribusi-pangan','distribusi-kosmetik','distribusi-oba-sk'), TRUE) ? 'true' : 'false' ?>">
                  <span>Sarana Distribusi</span>
                  <i class="bi bi-chevron-right tp-nav-chevron"></i>
                </a>
                <ul class="collapse <?= in_array($active, array('sarana-distribusi','distribusi-obat','distribusi-pangan','distribusi-kosmetik','distribusi-oba-sk'), TRUE) ? 'show' : '' ?> tp-submenu-l3" id="menuSaranaDistribusi">
                  <li><a href="<?= site_url('bisnis-proses/distribusi-obat') ?>" class="tp-nav-link <?= $active === 'distribusi-obat' ? 'active' : '' ?>">Distribusi Obat</a></li>
                  <li><a href="<?= site_url('bisnis-proses/distribusi-pangan') ?>" class="tp-nav-link <?= $active === 'distribusi-pangan' ? 'active' : '' ?>">Distribusi Pangan</a></li>
                  <li><a href="<?= site_url('bisnis-proses/distribusi-kosmetik') ?>" class="tp-nav-link <?= $active === 'distribusi-kosmetik' ? 'active' : '' ?>">Distribusi Kosmetik</a></li>
                  <li><a href="<?= site_url('bisnis-proses/distribusi-oba-sk') ?>" class="tp-nav-link <?= $active === 'distribusi-oba-sk' ? 'active' : '' ?>">Distribusi OBA &amp; SK</a></li>
                </ul>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/sarprod-md') ?>" class="tp-nav-link <?= $active === 'sarprod-md' ? 'active' : '' ?>"><span>Sarprod MD</span></a>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/sarprod-oba') ?>" class="tp-nav-link <?= $active === 'sarprod-oba' ? 'active' : '' ?>"><span>Sarprod OBA</span></a>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/sarprod-kosmetik') ?>" class="tp-nav-link <?= $active === 'sarprod-kosmetik' ? 'active' : '' ?>"><span>Sarprod Kosmetik</span></a>
              </li>
              <li class="tp-nav-item">
                <a class="tp-nav-link" data-bs-toggle="collapse" href="#menuSampling" role="button" aria-expanded="<?= in_array($active, array('sampling-uji-monev-tms','tl-sampel-tms','temuan-produk'), TRUE) ? 'true' : 'false' ?>">
                  <span>Sampling, Uji &amp; Monev TMS</span>
                  <i class="bi bi-chevron-right tp-nav-chevron"></i>
                </a>
                <ul class="collapse <?= in_array($active, array('sampling-uji-monev-tms','tl-sampel-tms','temuan-produk'), TRUE) ? 'show' : '' ?> tp-submenu-l3" id="menuSampling">
                  <li><a href="<?= site_url('bisnis-proses/tl-sampel-tms') ?>" class="tp-nav-link <?= $active === 'tl-sampel-tms' ? 'active' : '' ?>">TL Sampel TMS</a></li>
                  <li><a href="<?= site_url('bisnis-proses/temuan-produk') ?>" class="tp-nav-link <?= $active === 'temuan-produk' ? 'active' : '' ?>">Temuan Produk</a></li>
                </ul>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/iklan') ?>" class="tp-nav-link <?= $active === 'iklan' ? 'active' : '' ?>"><span>Iklan</span></a>
              </li>
              <li class="tp-nav-item">
                <div class="d-flex align-items-center">
                  <a href="<?= site_url('bisnis-proses/sppg') ?>" class="tp-nav-link flex-grow-1 <?= $active === 'sppg' ? 'active' : '' ?>">
                    <span>SPPG</span>
                  </a>
                  <button type="button" class="btn btn-link p-1 text-decoration-none tp-nav-link" data-bs-toggle="collapse" data-bs-target="#menuSppg" aria-expanded="<?= in_array($active, array('sppg','pendampingan-haccp-sppg','klb'), TRUE) ? 'true' : 'false' ?>" aria-label="Toggle submenu SPPG">
                    <i class="bi bi-chevron-right tp-nav-chevron"></i>
                  </button>
                </div>
                <ul class="collapse <?= in_array($active, array('sppg','pendampingan-haccp-sppg','klb'), TRUE) ? 'show' : '' ?> tp-submenu-l3" id="menuSppg">
                  <li><a href="<?= site_url('bisnis-proses/pendampingan-haccp-sppg') ?>" class="tp-nav-link <?= $active === 'pendampingan-haccp-sppg' ? 'active' : '' ?>">Pendampingan HACCP untuk SPPG</a></li>
                  <li><a href="<?= site_url('bisnis-proses/klb') ?>" class="tp-nav-link <?= $active === 'klb' ? 'active' : '' ?>">KLB</a></li>
                </ul>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/tembakau') ?>" class="tp-nav-link <?= $active === 'tembakau' ? 'active' : '' ?>"><span>Tembakau/Rokok Elektronik</span></a>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/cesium-137') ?>" class="tp-nav-link <?= $active === 'cesium-137' ? 'active' : '' ?>"><span>Cesium-137</span></a>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/tl-pengaduan') ?>" class="tp-nav-link <?= $active === 'tl-pengaduan' ? 'active' : '' ?>"><span>TL Pengaduan Konsumen</span></a>
              </li>
              <li class="tp-nav-item">
                <a href="<?= site_url('bisnis-proses/dak') ?>" class="tp-nav-link <?= $active === 'dak' ? 'active' : '' ?>"><span>DAK</span></a>
              </li>
              <li class="tp-nav-item">
                <div class="d-flex align-items-center">
                  <a href="<?= site_url('bisnis-proses/iku-tl') ?>" class="tp-nav-link flex-grow-1 <?= $active === 'iku-tl' ? 'active' : '' ?>">
                    <span>IKU TL</span>
                  </a>
                  <button type="button" class="btn btn-link p-1 text-decoration-none tp-nav-link" data-bs-toggle="collapse" data-bs-target="#menuIkuTl" aria-expanded="<?= in_array($active, array('iku-tl','monev-email'), TRUE) ? 'true' : 'false' ?>" aria-label="Toggle submenu IKU TL">
                    <i class="bi bi-chevron-right tp-nav-chevron"></i>
                  </button>
                </div>
                <ul class="collapse <?= in_array($active, array('iku-tl','monev-email'), TRUE) ? 'show' : '' ?> tp-submenu-l3" id="menuIkuTl">
                  <li><a href="<?= site_url('bisnis-proses/monev-email') ?>" class="tp-nav-link <?= $active === 'monev-email' ? 'active' : '' ?>">Monev Email</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class="tp-nav-item">
            <div class="d-flex align-items-center">
              <a href="<?= site_url('competency-innovation') ?>" class="tp-nav-link flex-grow-1 <?= $active === 'competency-innovation' ? 'active' : '' ?>">
                <span class="tp-nav-link-inner"><i class="bi bi-lightbulb tp-nav-icon"></i><span>Competency &amp; Innovation</span></span>
              </a>
              <button type="button" class="btn btn-link p-1 text-decoration-none tp-nav-link" data-bs-toggle="collapse" data-bs-target="#menuCompetencyInnovation" aria-expanded="<?= $is_ci_open ? 'true' : 'false' ?>" aria-label="Toggle submenu Competency & Innovation">
                <i class="bi bi-chevron-right tp-nav-chevron"></i>
              </button>
            </div>
            <ul class="collapse <?= $is_ci_open ? 'show' : '' ?> tp-submenu" id="menuCompetencyInnovation">
              <li><a href="<?= site_url('competency-innovation/sop') ?>" class="tp-nav-link <?= $active === 'ci-sop' ? 'active' : '' ?>">SOP</a></li>
              <li><a href="<?= site_url('competency-innovation/pelatihan') ?>" class="tp-nav-link <?= $active === 'ci-pelatihan' ? 'active' : '' ?>">Pelatihan</a></li>
              <li><a href="<?= site_url('competency-innovation/new-innovation') ?>" class="tp-nav-link <?= $active === 'ci-new-innovation' ? 'active' : '' ?>">New Innovation</a></li>
            </ul>
          </li>

          <!-- Program Review -->
          <li class="tp-nav-item">
            <a class="tp-nav-link" data-bs-toggle="collapse" href="#menuProgramReview" role="button" aria-expanded="<?= $is_pr_open ? 'true' : 'false' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-clipboard-check tp-nav-icon"></i><span>Program Review</span></span>
              <i class="bi bi-chevron-right tp-nav-chevron"></i>
            </a>
            <ul class="collapse <?= $is_pr_open ? 'show' : '' ?> tp-submenu" id="menuProgramReview">
              <li><a href="<?= site_url('program-review/money-bulanan') ?>" class="tp-nav-link <?= $active === 'money-bulanan' ? 'active' : '' ?>">Monev Bulanan</a></li>
              <li><a href="<?= site_url('program-review/system-audit') ?>" class="tp-nav-link <?= $active === 'system-audit' ? 'active' : '' ?>">System Audit</a></li>
              <li><a href="<?= site_url('program-review/document-review') ?>" class="tp-nav-link <?= $active === 'document-review' ? 'active' : '' ?>">Document Review</a></li>
              <li><a href="<?= site_url('program-review/management-review') ?>" class="tp-nav-link <?= $active === 'management-review' ? 'active' : '' ?>">Management Review</a></li>
            </ul>
          </li>
        </ul>

        <?php if ($current_user->role === 'admin'): ?>
        <div class="tp-nav-section-label mt-3">Administrasi</div>
        <ul class="tp-nav-list">
          <li class="tp-nav-item">
            <a href="<?= site_url('admin/dashboard') ?>" class="tp-nav-link">
              <span class="tp-nav-link-inner"><i class="bi bi-shield-lock tp-nav-icon"></i><span>Admin Dashboard</span></span>
            </a>
          </li>
        </ul>
        <?php endif; ?>
      </nav>
    </aside>

    <div class="tp-main">
      <header class="tp-topbar">
        <div class="tp-topbar-left">
          <button type="button" class="tp-toggle-btn" id="tpSidebarToggle" aria-label="Toggle Sidebar">
            <i class="bi bi-list"></i>
          </button>
          <div class="tp-breadcrumb-wrap">
            <h1 class="tp-page-title"><?= html_escape($page_title) ?></h1>
            <ol class="tp-breadcrumb">
              <?php foreach ($breadcrumb as $idx => $item): ?>
                <?php if ($idx === 0): ?>
                  <li><a href="<?= site_url('home') ?>"><?= html_escape($item) ?></a></li>
                <?php else: ?>
                  <li>/</li>
                  <li><?= html_escape($item) ?></li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>

        <div class="tp-topbar-right">
          <button type="button" class="tp-toggle-btn" id="tpThemeToggle" aria-label="Ganti Tema (Light / Dark)" title="Ganti Tema (Light / Dark)">
            <i class="bi bi-moon-stars"></i>
          </button>
          <div class="dropdown">
            <button class="tp-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="tp-avatar"><?= strtoupper(substr($current_user->full_name, 0, 2)) ?></div>
              <div class="tp-user-meta d-none d-sm-block">
                <span class="tp-user-name"><?= html_escape($current_user->full_name) ?></span>
                <span class="tp-user-role"><?= ucfirst(html_escape($current_user->role)) ?></span>
              </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($current_user->role === 'admin'): ?>
                <li><a class="dropdown-item" href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </div>
        </div>
      </header>

      <div class="w-100 overflow-hidden border-bottom" style="height: 170px; border-color: var(--tp-border) !important;">
        <img
          src="<?= base_url('assets/images/header-gedung.jpg') ?>"
          alt="Laboratorium Balai Besar POM di Bandar Lampung - Gedung Beguwai"
          class="w-100 h-100"
          style="object-fit: cover; object-position: center 35%; display: block;"
        >
      </div>

      <main class="tp-content">
        <?php $this->load->view($content_view); ?>
      </main>

      <footer class="tp-footer">
        <span>TABIK PUN &mdash; Catatan Bukti Inspeksi &amp; Penyimpanan Unik (BPOM)</span>
        <span>Portal Internal</span>
      </footer>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/tabikpun.js') ?>"></script>
</body>
</html>
