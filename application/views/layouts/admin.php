<?php $active = isset($active_menu) ? $active_menu : ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= html_escape($page_title) ?> &mdash; Admin TABIK PUN</title>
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
    <aside class="tp-sidebar" aria-label="Navigasi Admin">
      <div class="tp-sidebar-brand">
        <a href="<?= site_url('admin/dashboard') ?>" class="tp-brand-link">
          <img src="<?= base_url('assets/images/logo-tabikpun.svg') ?>" alt="Logo TABIK PUN" width="34" height="34" style="border-radius: 8px; flex-shrink: 0;">
          <div class="tp-brand-text">
            <span class="tp-brand-title">TABIK PUN</span>
            <span class="tp-brand-sub">Administrasi Sistem</span>
          </div>
        </a>
      </div>

      <nav class="tp-sidebar-nav">
        <div class="tp-nav-section-label">Administrasi</div>
        <ul class="tp-nav-list">
          <li class="tp-nav-item">
            <a href="<?= site_url('admin/dashboard') ?>" class="tp-nav-link <?= $active === 'admin-dashboard' ? 'active' : '' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-speedometer2 tp-nav-icon"></i><span>Dashboard</span></span>
            </a>
          </li>
          <li class="tp-nav-item">
            <a href="<?= site_url('admin/users') ?>" class="tp-nav-link <?= $active === 'admin-users' ? 'active' : '' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-people tp-nav-icon"></i><span>Manajemen Pengguna</span></span>
            </a>
          </li>
          <li class="tp-nav-item">
            <a href="<?= site_url('admin/activity-logs') ?>" class="tp-nav-link <?= $active === 'admin-logs' ? 'active' : '' ?>">
              <span class="tp-nav-link-inner"><i class="bi bi-clock-history tp-nav-icon"></i><span>Activity Logs</span></span>
            </a>
          </li>
        </ul>

        <div class="tp-nav-section-label mt-3">Portal</div>
        <ul class="tp-nav-list">
          <li class="tp-nav-item">
            <a href="<?= site_url('home') ?>" class="tp-nav-link">
              <span class="tp-nav-link-inner"><i class="bi bi-arrow-left tp-nav-icon"></i><span>Kembali ke Portal</span></span>
            </a>
          </li>
        </ul>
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
              <li><a href="<?= site_url('home') ?>">TABIK PUN</a></li>
              <li>/</li>
              <li><?= html_escape($page_title) ?></li>
            </ol>
          </div>
        </div>
        <div class="tp-topbar-right">
          <button type="button" class="tp-toggle-btn" id="tpThemeToggle" aria-label="Ganti Tema (Light / Dark)" title="Ganti Tema (Light / Dark)">
            <i class="bi bi-moon-stars"></i>
          </button>
          <a href="<?= site_url('logout') ?>" class="btn btn-tp-outline btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
      </header>

      <main class="tp-content">
        <?php if ($this->session->flashdata('admin_success')): ?>
          <div class="alert alert-success py-2 px-3" style="font-size:13px;"><?= html_escape($this->session->flashdata('admin_success')) ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('admin_error')): ?>
          <div class="alert alert-danger py-2 px-3" style="font-size:13px;"><?= html_escape($this->session->flashdata('admin_error')) ?></div>
        <?php endif; ?>

        <?php $this->load->view($content_view); ?>
      </main>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/tabikpun.js') ?>"></script>
</body>
</html>
