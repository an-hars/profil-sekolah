<?= $this->extend('admin/layout/main_layout') ?>




<?= $this->section('content') ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4 text-3xl font-bold"><?= esc($title) ?></h1>

            <!-- Menampilkan error validasi -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <p class="fw-bold">Gagal memperbarui data:</p>
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-md">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="<?= route_to('admin.users.update', $user['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT"> <!-- Penting untuk update -->

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= old('username', $user['username']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $user['email']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="student" <?= old('role', $user['role']) == 'student' ? 'selected' : '' ?>>Student</option>
                                    <option value="admin" <?= old('role', $user['role']) == 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select" id="is_active" name="is_active" required>
                                    <option value="1" <?= old('is_active', $user['is_active']) == '1' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= old('is_active', $user['is_active']) == '0' ? 'selected' : '' ?>>Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">
                        <p class="text-muted">Ganti Password (Opsional)</p>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti password. Minimal 8 karakter.</small>
                        </div>

                        <div class="mb-3">
                            <label for="pass_confirm" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="pass_confirm" name="pass_confirm">
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-5">
                            <a href="<?= route_to('admin.users.index') ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Update User</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>