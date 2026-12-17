<div class="tp-panel">
  <h2 class="tp-panel-title">Riwayat Aktivitas &amp; Audit Log (<?= (int) $total_rows ?>)</h2>

  <div class="table-responsive">
    <table class="tp-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Pengguna</th>
          <th>Aksi</th>
          <th>Deskripsi</th>
          <th>IP Address</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr><td colspan="5" class="text-muted text-center py-3">Belum ada catatan aktivitas.</td></tr>
        <?php else: ?>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td><?= html_escape($log->created_at) ?></td>
              <td><?= $log->username ? '<code>' . html_escape($log->username) . '</code>' : '<span class="text-muted">System/Guest</span>' ?></td>
              <td><code><?= html_escape($log->action) ?></code></td>
              <td><?= html_escape($log->description) ?></td>
              <td><?= html_escape($log->ip_address) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
