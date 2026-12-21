<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login &mdash; TABIK PUN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/tabikpun.css') ?>" rel="stylesheet">
  <style>
    body.tp-login-page {
      position: relative;
    }

    body.tp-login-page::before {
      content: "";
      position: fixed;
      inset: 0;
      background: url('<?= base_url('assets/images/bg-login.jpg') ?>') center center / cover no-repeat;
      opacity: 0.25;
      z-index: 0;
      pointer-events: none;
    }

    .tp-login-ref-card {
      width: 100%;
      max-width: 390px;
      background-color: var(--tp-surface);
      border: 1px solid var(--tp-border);
      border-radius: 10px;
      padding: 64px 32px 32px;
      position: relative;
      z-index: 1;
      margin-top: 44px;
      box-shadow: var(--tp-shadow-md);
    }

    .tp-login-avatar-badge {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      background-color: var(--tp-magenta);
      border: 4px solid var(--tp-surface);
      box-shadow: var(--tp-shadow-sm);
      position: absolute;
      top: -42px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .tp-underline-field {
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1.5px solid var(--tp-border-strong);
      padding: 8px 2px;
      transition: border-color 0.2s ease;
    }

    .tp-underline-field:focus-within {
      border-bottom-color: var(--tp-magenta);
    }

    .tp-underline-field i.tp-field-icon {
      color: var(--tp-magenta);
      font-size: 16px;
      flex-shrink: 0;
    }

    .tp-underline-field input {
      border: none;
      background: transparent;
      outline: none;
      width: 100%;
      color: var(--tp-text);
      font-size: 14px;
    }

    .tp-underline-field input::placeholder {
      color: var(--tp-text-light);
    }

    .tp-underline-eye {
      background: none;
      border: none;
      color: var(--tp-text-muted);
      padding: 0 4px;
      cursor: pointer;
    }

    .tp-underline-eye:hover {
      color: var(--tp-magenta);
    }
  </style>
</head>
<body class="tp-login-page">
  <div class="tp-login-ref-card">
    <div class="tp-login-avatar-badge">
      <img src="<?= base_url('assets/images/logo-tabikpun.svg') ?>" alt="Logo TABIK PUN" width="54" height="54">
    </div>

    <div class="text-center mb-4">
      <h1 class="h5 fw-bold mb-1">TABIK PUN</h1>
      <p class="text-muted mb-0" style="font-size: 12px;">Catatan Bukti Inspeksi &amp; Penyimpanan Unik</p>
    </div>

    <?php if ($this->session->flashdata('auth_error')): ?>
      <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:13px;" role="alert">
        <?= html_escape($this->session->flashdata('auth_error')) ?>
      </div>
    <?php endif; ?>

    <?= form_open('login', array('novalidate' => 'novalidate')) ?>
      <div class="mb-4">
        <div class="tp-underline-field">
          <i class="bi bi-person tp-field-icon"></i>
          <input type="text" id="username" name="username" value="<?= set_value('username') ?>" placeholder="Username" required autofocus>
        </div>
      </div>

      <div class="mb-4">
        <div class="tp-underline-field">
          <i class="bi bi-lock tp-field-icon"></i>
          <input type="password" id="password" name="password" placeholder="Password" required>
          <button class="tp-underline-eye tp-toggle-password" type="button" data-target="#password" aria-label="Tampilkan password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-tp-primary w-100 py-2 fw-semibold" style="letter-spacing: 0.06em;">
        LOGIN
      </button>
    <?= form_close() ?>

    <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size:11.5px; border-color: var(--tp-border) !important;">
      Portal Internal BPOM &bull; Akses terbatas untuk pengguna terdaftar
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/tabikpun.js') ?>"></script>
</body>
</html>
