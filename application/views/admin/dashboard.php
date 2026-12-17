<div class="tp-stat-strip">
  <div class="tp-stat-item">
    <div class="tp-stat-label">Total Pengguna</div>
    <div class="tp-stat-value"><?= (int) $stats['total'] ?></div>
  </div>
  <div class="tp-stat-item">
    <div class="tp-stat-label">Akun Aktif</div>
    <div class="tp-stat-value"><?= (int) $stats['active'] ?></div>
  </div>
  <div class="tp-stat-item">
    <div class="tp-stat-label">Akun Nonaktif</div>
    <div class="tp-stat-value"><?= (int) $stats['inactive'] ?></div>
  </div>
  <div class="tp-stat-item">
    <div class="tp-stat-label">Administrator</div>
    <div class="tp-stat-value"><?= (int) $stats['admins'] ?></div>
  </div>
</div>

<div class="tp-panel">
  <h2 class="tp-panel-title">Aktivitas Login Terbaru</h2>
  <div class="table-responsive">
    <table class="tp-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Username</th>
          <th>Status</th>
          <th>IP Address</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recent_attempts)): ?>
          <tr><td colspan="4" class="text-muted text-center py-3">Belum ada aktivitas login.</td></tr>
        <?php else: ?>
          <?php foreach ($recent_attempts as $attempt): ?>
            <tr>
              <td><?= html_escape($attempt->attempted_at) ?></td>
              <td><code><?= html_escape($attempt->username) ?></code></td>
              <td>
                <?php if ($attempt->status === 'success'): ?>
                  <span class="tp-badge tp-badge-active">Berhasil</span>
                <?php else: ?>
                  <span class="tp-badge tp-badge-inactive">Gagal</span>
                <?php endif; ?>
              </td>
              <td><?= html_escape($attempt->ip_address) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
