<?= $this->extend('admin/layout/main_layout') ?>

<?php // (Opsional) Mengatur judul halaman khusus untuk halaman ini ?>
<?= $this->section('title') ?>
    Admin Dashboard
<?= $this->endSection() ?>

<?php // Ini adalah konten utama halaman ?>
<?= $this->section('content') ?>

    <h1 class="h3 mb-4">Selamat Datang, <?= esc(session()->get('admin_username')) ?>!</h1>

    <p>Ini adalah halaman utama panel admin kamu yang sekarang sudah menggunakan layout baru.</p>

    <!-- Contoh Card Statistik (Bisa kamu kembangkan) -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total User</h5>
                    <p class="card-text fs-3">150</p>
                    <a href="#" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Events Akan Datang</h5>
                    <p class="card-text fs-3">4</p>
                    <a href="#" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Skor ICB Hari Ini</h5>
                    <p class="card-text fs-3">850</p>
                    <a href="#" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                </div>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>

