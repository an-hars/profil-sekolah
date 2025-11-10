<?= $this->extend('admin/layout/main_layout') ?>



<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4"><?= esc($title) ?></h1>

            <!-- Tombol Tambah User Baru -->
            <a href="<?= route_to('admin.users.new') ?>" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle me-2"></i>Tambah User Baru
            </a>

            <!-- Menampilkan Pesan Sukses (Flashdata) -->
            <?php if (session()->getFlashdata('message')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('message') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Menampilkan Pesan Error (Flashdata) -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)) : ?>
                                    <?php foreach ($users as $key => $user) : ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= esc($user['username']) ?></td>
                                            <td><?= esc($user['email']) ?></td>
                                            <td><?= esc(ucfirst($user['role'])) // Menjadikan 'admin' -> 'Admin' ?></td>
                                            <td>
                                                <?php if ($user['is_active'] == 1) : ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php else : ?>
                                                    <span class="badge bg-danger">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <!-- Tombol Edit -->
                                                <a href="<?= route_to('admin.users.edit', $user['id']) ?>" class="btn btn-sm btn-warning me-1">
                                                    <i class="bi bi-pencil-fill"></i> Edit
                                                </a>
                                                
                                                <!-- Form Tombol Delete (HARUS menggunakan form) -->
                                                <form action="<?= route_to('admin.users.delete', $user['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                    <!-- Method Spoofing untuk DELETE -->
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash-fill"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data user.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>