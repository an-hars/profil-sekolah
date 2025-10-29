<?= $this->extend('admin/layout/main_layout') ?>

<?php // Judul Halaman ?>
<?= $this->section('title') ?>
    Kelola Teachers
<?= $this->endSection() ?>

<?php // Konten Halaman ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Guru (Teachers)</h1>
    <a href="<?= route_to('admin.teachers.new') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Guru Baru
    </a>
</div>

<!-- Menampilkan Pesan Sukses/Error (Flashdata) -->
<?php if (session()->getFlashdata('message')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php elseif (session()->getFlashdata('error')) : ?>
     <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="card-title mb-0">Data Guru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Posisi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($teachers) && is_array($teachers)) : ?>
                        <?php foreach ($teachers as $index => $teacher) : ?>
                            <tr>
                                <th scope="row"><?= $index + 1 ?></th>
                                <td>
                                    <img src="<?= base_url(esc($teacher['image_url'], 'attr')) ?>" 
                                         alt="<?= esc($teacher['name'], 'attr') ?>" 
                                         width="80" 
                                         class="img-thumbnail"
                                         onerror="this.src='https://placehold.co/80x80/eee/aaa?text=Img';">
                                </td>
                                <td><?= esc($teacher['name']) ?></td>
                                <td><?= esc($teacher['position']) ?></td>
                                <td>
                                    <a href="<?= route_to('admin.teachers.edit', $teacher['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <!-- Tombol Hapus (gunakan form untuk keamanan) -->
                                    <form action="<?= route_to('admin.teachers.delete', $teacher['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

