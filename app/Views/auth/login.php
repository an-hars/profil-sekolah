<<<<<<< HEAD
<?php 
// Menggunakan layout utama yang telah kita definisikan (asumsi path: app/Views/layouts/university_layout.php)
// Layout ini sudah memuat <head>, Topbar/Hero, Footer, dan scripts.
?>
<?= $this->extend('layouts/university_layout') ?>

<?php 
// Bagian 'content' adalah tempat semua konten unik halaman ini akan diletakkan.
// Konten ini akan ditempatkan di dalam tag <main> pada university_layout.php.
?>
<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Login Akun</h4>
                </div>
                <div class="card-body p-4">

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($errors)): ?>
                        <div class="alert alert-warning">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('login') ?>" method="post">
                        <?= csrf_field() ?> 

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary mt-3">Login</button>
                        </div>
                    </form>

                </div>
                <div class="card-footer text-center">
                    Belum punya akun? <a href="<?= base_url('register') ?>">Daftar di sini</a>
=======
<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="fw-light my-4">Login Akun Sekolah</h3>
                </div>
                <div class="card-body">
                    
                    <!-- Menampilkan Pesan dari Controller (Success/Error) -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <?= form_open('/authenticate') ?>
                        
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Username atau Nomor Telepon</label>
                            <input class="form-control" id="inputUsername" type="text" name="username" placeholder="Masukkan Username/Nomor HP" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Password</label>
                            <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Masukkan Password" required />
                        </div>

                        <div class="d-grid mt-4 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">Login</button>
                        </div>
                    <?= form_close() ?>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="<?= base_url('register') ?>">Belum punya akun? Daftar Sekarang!</a></div>
>>>>>>> 0e3a2868d6fb850a30dcbb413947ddf561e964c2
                </div>
            </div>
        </div>
    </div>
</div>
<<<<<<< HEAD

<?= $this->endSection() ?>
=======
<?= $this->endSection() ?>
>>>>>>> 0e3a2868d6fb850a30dcbb413947ddf561e964c2
