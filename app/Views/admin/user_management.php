<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>
<!-- Memuat Chart.js untuk Diagram Batang -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container my-5">
    <h1 class="mb-4 text-3xl font-bold"><?= esc($title) ?></h1>
    
    <!-- Bagian Filter -->
    <div class="card shadow-md mb-5">
        <div class="card-body">
            <h5 class="card-title mb-3">Filter Laporan</h5>
            <form action="<?= url_to('AdminController::dashboard') ?>" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="month" class="form-label">Pilih Bulan</label>
                    <select name="month" id="month" class="form-select">
                        <?php foreach ($months as $num => $name): ?>
                            <option value="<?= $num ?>" <?= $selectedMonth == $num ? 'selected' : '' ?>>
                                <?= esc($name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="year" class="form-label">Pilih Tahun</label>
                    <input type="number" name="year" id="year" class="form-control" value="<?= esc($selectedYear) ?>" min="2020" max="<?= date('Y') + 1 ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-full">Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="p-4 bg-blue-100 rounded-xl shadow-md">
                <p class="text-sm text-blue-800">Bulan Laporan</p>
                <h4 class="text-2xl font-semibold text-blue-900"><?= $months[$selectedMonth] ?? 'N/A' ?> <?= esc($selectedYear) ?></h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-green-100 rounded-xl shadow-md">
                <p class="text-sm text-green-800">Total Siswa Terdaftar</p>
                <h4 class="text-2xl font-semibold text-green-900"><?= esc($totalStudents) ?></h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-indigo-100 rounded-xl shadow-md">
                <p class="text-sm text-indigo-800">Siswa dengan Skor (Bulan Ini)</p>
                <h4 class="text-2xl font-semibold text-indigo-900"><?= count($reportData['data']) ?></h4>
            </div>
        </div>
    </div>

    <!-- Diagram Batang ICB -->
    <div class="card shadow-lg p-4">
        <h3 class="card-title mb-4">Akumulasi Skor ICB Mahasiswa</h3>
        
        <?php if (!empty($reportData['data'])): ?>
            <canvas id="icbBarChart" style="max-height: 400px;"></canvas>
        <?php else: ?>
            <div class="text-center p-10 bg-yellow-50 rounded-xl border-2 border-yellow-300">
                <p class="text-xl font-medium text-yellow-800">Belum ada data ICB yang tercatat untuk bulan ini.</p>
                <p class="text-gray-600 mt-2">Pastikan siswa telah mengisi kegiatan harian atau coba pilih bulan/tahun yang berbeda.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($reportData['data'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('icbBarChart');
            const data = {
                labels: <?= json_encode($reportData['labels']) ?>,
                datasets: [{
                    label: 'Total Skor ICB',
                    data: <?= json_encode($reportData['data']) ?>,
                    backgroundColor: <?= json_encode($reportData['backgroundColor']) ?>,
                    borderColor: 'rgb(255, 255, 255, 0.8)',
                    borderWidth: 1
                }]
            };

            new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Peringkat Skor ICB (Tertinggi ke Terendah)'
                        }
                    }
                }
            });
        });
    </script>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>
