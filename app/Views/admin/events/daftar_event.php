<?= $this->extend('admin/layout/main_layout') ?>

<?php // Judul Halaman ?>
<?= $this->section('title') ?>
    Kelola Events
<?= $this->endSection() ?>

<?php // Konten Halaman ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Events</h1>
    <a href="<?= route_to('admin.events.new') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Event Baru
    </a>
</div>

<!-- Menampilkan Pesan Sukses (Flashdata) -->
<?php if (session()->getFlashdata('message')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Judul Event</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($events) && is_array($events)) : ?>
                        <?php foreach ($events as $index => $event) : ?>
                            <tr>
                                <th scope="row"><?= $index + 1 ?></th>
                                <td>
                                    <img src="<?= esc($event['image_url'], 'attr') ?>" alt="<?= esc($event['title'], 'attr') ?>" width="100" class="img-thumbnail">
                                </td>
                                <td><?= esc($event['title']) ?></td>
                                <td><?= esc(date('d F Y', strtotime($event['event_date']))) ?></td>
                                <td>
                                    <a href="<?= route_to('admin.events.edit', $event['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <!-- Tombol Hapus (gunakan form untuk keamanan) -->
                                    <form action="<?= route_to('admin.events.delete', $event['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?');">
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
                            <td colspan="5" class="text-center">Belum ada data event.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
