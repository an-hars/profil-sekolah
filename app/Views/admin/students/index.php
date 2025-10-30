<?php 
// File: app/Views/admin/students/index.php 
// Asumsi ini akan dimuat di dalam layout admin Anda
// Jika tidak, Anda perlu menambahkan tag <!DOCTYPE html>, <head>, <body>
?>

<div class="container-fluid px-4"> 
    <h1 class="mt-4"><?= $pageTitle ?? 'Daftar Siswa' ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item active">Daftar Siswa</li>
    </ol>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-users me-1"></i>
            Data Siswa Terdaftar
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('message')): ?>
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('message') ?>
                </div>
            <?php endif; ?>

            <?php if (empty($students)): ?>
                <div class="alert alert-info" role="alert">
                    Belum ada data siswa yang terdaftar.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatablesSimple">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Username Akun</th>
                                <th>Email Akun</th>
                                <th>NISN</th>
                                <th>Kelas</th>
                                <th>Aksi</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($student['full_name']) ?></td>
                                <td><?= esc($student['username']) ?></td>
                                <td><?= esc($student['email']) ?></td>
                                <td><?= esc($student['nisn'] ?? '-') ?></td>
                                <td><?= esc($student['class'] ?? '-') ?></td>
                                <td>
                                    <!-- Tambahkan tombol aksi di sini nanti (Edit/Hapus) -->
                                    <a href="#" class="btn btn-sm btn-info disabled" title="Edit (Coming Soon)">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                     <a href="#" class="btn btn-sm btn-danger disabled" title="Hapus (Coming Soon)">
                                        <i class="fas fa-trash"></i>
                                     </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php 
// Jika Anda menggunakan DataTables (seperti template SB Admin),
// Anda mungkin perlu menambahkan script JS di sini atau di layout admin.
// Contoh:
// $this->section('scripts') ?>
// <script>
// window.addEventListener('DOMContentLoaded', event => {
//     const datatablesSimple = document.getElementById('datatablesSimple');
//     if (datatablesSimple) {
//         new simpleDatatables.DataTable(datatablesSimple);
//     }
// });
// </script>
// <?php // $this->endSection() ?>

