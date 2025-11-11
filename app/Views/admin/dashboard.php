    <?= $this->extend('admin/layout/main_layout') ?>

    <?php // Mengatur judul halaman (diambil dari controller) ?>
    <?= $this->section('title') ?>
        <?= esc($pageTitle ?? 'Admin Dashboard') ?>
    <?= $this->endSection() ?>

    <?php // Ini adalah konten utama halaman ?>
    <?= $this->section('content') ?>

        <?php
            // ==========================================================
            // === PERBAIKAN PENTING: KUNCI SESI YANG BENAR ===
            // Kita panggil 'username', bukan 'admin_username'
            // Sesuai dengan yang diatur di AuthController.php
            // ==========================================================
        ?>
        <h1 class="h3 mb-4">Selamat Datang, <?= esc(session()->get('username')) ?>!</h1>

        <p>Ini adalah halaman utama panel admin kamu.</p>

        <!-- Card Statistik Dinamis -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <?php // TAMBAHKAN 'h-100' di sini ?>
                <div class="card text-white bg-primary shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total User</h5>
                        <?php // Tampilkan data dari controller ?>
                        <p class="card-text fs-3"><?= esc($totalUsers ?? 0) ?></p>
                        <a href="<?= site_url('admin/users') ?>" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <?php // TAMBAHKAN 'h-100' di sini ?>
                <div class="card text-white bg-success shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Events Akan Datang</h5>
                        <?php // Tampilkan data dari controller ?>
                        <p class="card-text fs-3"><?= esc($upcomingEvents ?? 0) ?></p>
                        <a href="<?= site_url('admin/events') ?>" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <?php // TAMBAHKAN 'h-100' di sini ?>
                <div class="card text-white bg-info shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Skor ICB Hari Ini</h5>
                        <?php // Tampilkan data dari controller ?>
                        <p class="card-text fs-3"><?= esc($todayScore ?? 0) ?></p>
                        <a href="#" class="text-white small">Lihat detail <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>
        </div>

    <?= $this->endSection() ?>