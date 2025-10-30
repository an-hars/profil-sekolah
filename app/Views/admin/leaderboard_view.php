<?php 
// Asumsi: File ini di-extend oleh layout admin Anda
// Jika tidak punya, Anda bisa tambahkan extend layout default di sini
// <?= $this->extend('layouts/default_layout') ?>
// <?= $this->section('content') ?>
?>

<div class="container py-5">
    
    <!-- Judul Halaman -->
    <h1 class="h2 fw-bold mb-3"><?= esc($title ?? 'Laporan') ?></h1>
    <p class="lead mb-4">Menampilkan peringkat akumulatif siswa berdasarkan skor ICB.</p>

    <!-- FORM FILTER BULAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= base_url('admin/report') ?>" class="d-flex flex-wrap align-items-end">
                <div class="me-3 mb-2">
                    <label for="month_picker" class="form-label fw-bold">Pilih Bulan</label>
                    <!-- 
                        Input 'month' ini akan mengirim data format YYYY-MM (misal: 2025-10)
                        yang akan ditangkap oleh Controller Anda
                    -->
                    <input 
                        type="month" 
                        class="form-control form-control-lg" 
                        id="month_picker" 
                        name="month" 
                        value="<?= esc($selectedMonth) ?>">
                </div>
                <button type="submit" class="btn btn-primary btn-lg mb-2">Tampilkan Laporan</button>
            </form>
            <hr>
            <h5 class="mb-0">
                Laporan untuk periode: 
                <span class="fw-bold text-success">
                    <?= date('d F Y', strtotime($startDate)) ?>
                </span> 
                s/d 
                <span class="fw-bold text-success">
                    <?= date('d F Y', strtotime($endDate)) ?>
                </span>
            </h5>
        </div>
    </div>

    <!-- TABEL LEADERBOARD DINAMIS -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Peringkat Siswa</h5>
        </div>
        
        <!-- Tabel Responsif -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-center" style="width: 80px;">Peringkat</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col" class="text-end" style="width: 150px;">Total Skor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($leaderboardData)): ?>
                        <!-- Jika tidak ada data -->
                        <tr>
                            <td colspan="3" class="text-center p-5">
                                <h4 class="text-muted">Tidak ada data skor</h4>
                                <p class="mb-0">Belum ada siswa yang menginput skor pada bulan ini.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <!-- Looping data leaderboard -->
                        <?php foreach ($leaderboardData as $index => $row): ?>
                            <tr>
                                <td class="text-center">
                                    <!-- Logika Peringkat (No. 1, 2, 3) -->
                                    <span class="fw-bold h5">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold d-block"><?= esc($row['full_name']) ?></span>
                                </td>
                                <td class="text-end">
                                    <!-- Total Skor (di-format) -->
                                    <span class="h4 fw-bold text-primary me-3">
                                        <?= number_format($row['total_score']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php 
// Jika Anda pakai extend layout, tutup section-nya
// <?= $this->endSection() ?> 
?>
