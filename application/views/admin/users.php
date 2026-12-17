<div class="tp-panel">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="tp-panel-title border-0 m-0 p-0">Daftar Pengguna (<?= (int) $total_rows ?>)</h2>
    <button type="button" class="btn btn-tp-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
      <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
    </button>
  </div>

  <form method="get" action="<?= site_url('admin/users') ?>" class="row g-2 mb-3">
    <div class="col-md-5">
      <input type="text" name="q" value="<?= html_escape($search) ?>" class="form-control form-control-sm" placeholder="Cari nama atau username...">
    </div>
    <div class="col-md-3">
      <select name="role" class="form-select form-select-sm">
        <option value="">Semua Role</option>
        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>User</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select form-select-sm">
        <option value="">Semua Status</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-1">
      <button type="submit" class="btn btn-tp-outline btn-sm w-100">Filter</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="tp-table">
      <thead>
        <tr>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Role</th>
          <th>Status</th>
          <th>Terakhir Login</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr><td colspan="6" class="text-muted text-center py-3">Tidak ada pengguna ditemukan.</td></tr>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= html_escape($u->full_name) ?></td>
              <td><code><?= html_escape($u->username) ?></code></td>
              <td>
                <span class="tp-badge <?= $u->role === 'admin' ? 'tp-badge-admin' : 'tp-badge-user' ?>">
                  <?= ucfirst(html_escape($u->role)) ?>
                </span>
              </td>
              <td>
                <span class="tp-badge <?= $u->status === 'active' ? 'tp-badge-active' : 'tp-badge-inactive' ?>">
                  <?= $u->status === 'active' ? 'Aktif' : 'Nonaktif' ?>
                </span>
              </td>
              <td><?= $u->last_login ? html_escape($u->last_login) : '<span class="text-muted">Belum pernah</span>' ?></td>
              <td>
                <div class="d-flex flex-wrap gap-1">
                  <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-bs-toggle="modal" data-bs-target="#editUserModal<?= (int) $u->id ?>">Edit</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-bs-toggle="modal" data-bs-target="#resetPassModal<?= (int) $u->id ?>">Reset Password</button>
                  <?= form_open('admin/users/delete/' . (int) $u->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus pengguna ini?');")) ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                  <?= form_close() ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <?= form_open('admin/users/create', array('class' => 'modal-content')) ?>
      <div class="modal-header">
        <h5 class="modal-title fs-6 fw-bold">Tambah Pengguna Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="full_name" class="form-control" required maxlength="150">
        </div>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required maxlength="100">
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="active">Aktif</option>
              <option value="inactive">Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password (min. 8 karakter)</label>
          <input type="password" name="password" class="form-control" required minlength="8">
        </div>
        <div class="mb-0">
          <label class="form-label">Konfirmasi Password</label>
          <input type="password" name="confirm_password" class="form-control" required minlength="8">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-tp-outline" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-tp-primary">Simpan</button>
      </div>
    <?= form_close() ?>
  </div>
</div>

<?php foreach ($users as $u): ?>
  <!-- Modal Edit Pengguna -->
  <div class="modal fade" id="editUserModal<?= (int) $u->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <?= form_open('admin/users/update/' . (int) $u->id, array('class' => 'modal-content')) ?>
        <div class="modal-header">
          <h5 class="modal-title fs-6 fw-bold">Edit Pengguna</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="full_name" class="form-control" value="<?= html_escape($u->full_name) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= html_escape($u->username) ?>" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label">Role</label>
              <select name="role" class="form-select">
                <option value="user" <?= $u->role === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $u->role === 'admin' ? 'selected' : '' ?>>Admin</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <option value="active" <?= $u->status === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $u->status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-tp-outline" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-tp-primary">Simpan Perubahan</button>
        </div>
      <?= form_close() ?>
    </div>
  </div>

  <!-- Modal Reset Password -->
  <div class="modal fade" id="resetPassModal<?= (int) $u->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <?= form_open('admin/users/reset-password/' . (int) $u->id, array('class' => 'modal-content')) ?>
        <div class="modal-header">
          <h5 class="modal-title fs-6 fw-bold">Reset Password &mdash; <?= html_escape($u->username) ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Password Baru (min. 8 karakter)</label>
            <input type="password" name="password" class="form-control" required minlength="8">
          </div>
          <div class="mb-0">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="8">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-tp-outline" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-tp-primary">Reset Password</button>
        </div>
      <?= form_close() ?>
    </div>
  </div>
<?php endforeach; ?>
