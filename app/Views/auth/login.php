<?php 
// Pastikan Form Helper sudah dimuat di Controller sebelum memanggil view ini.
// (Contoh: di Controller Auth.php, tambahkan helper(['form']);)
?>
<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <!-- Menggunakan col-md-6 col-lg-5 untuk tampilan yang sedikit lebih lebar dari 4, agar lebih seimbang di desktop. -->
        <div class="col-md-6 col-lg-5">
            <!-- Menjaga shadow-2xl dan rounded-xl untuk efek card yang menonjol -->
            <div class="card shadow-2xl border-0 rounded-xl overflow-hidden bg-white"> <!-- Background Card Putih untuk Kontras -->
                
                <!-- Header Card (Desain Lebih Menonjol dengan Ikon) -->
                <div class="card-header bg-primary text-white text-center py-4">
                    <!-- Ikon/Logo Universitas (Asumsi Bootstrap Icons tersedia) -->
                    <i class="bi bi-mortarboard-fill h1 mb-3 d-block"></i> 
                    <h1 class="h3 fw-bold mb-1">Selamat Datang</h1>
                    <p class="mb-0 small opacity-75">Silakan masuk untuk mengakses akun Anda.</p>
                </div>

                <div class="card-body p-5">
                    
                    <!-- 1. Menampilkan Error/Success Flashdata (Pesan singkat) -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> <!-- Asumsi Bootstrap Icons tersedia -->
                            <div><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <!-- Asumsi Bootstrap Icons tersedia -->
                            <!-- PERBAIKAN: Menambahkan penutup PHP tag (?>) di sini -->
                            <div><?= session()->getFlashdata('error') ?></div> 
                        </div>
                    <?php endif; ?>

                    <!-- 2. Menampilkan Error Validasi (Array $errors) -->
                    <?php if (isset($errors)): ?>
                        <div class="alert alert-warning">
                            <p class="mb-1 fw-bold">Perhatian, terdapat kesalahan input:</p>
                            <ul class="mb-0 ps-3 small">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Judul Form sebagai pemisah visual -->
                    <h5 class="text-center text-secondary mb-4 pt-2 border-bottom pb-3 fw-medium">
                        Masukkan Detail Akun Anda
                    </h5>

                    <!-- MENGGUNAKAN FORM HELPER -->
                    <?= form_open('/authenticate') ?>
                        
                        <!-- Username/Email/Nomor HP Input -->
                        <div class="mb-4">
                            <label for="inputUsername" class="form-label text-dark fw-semibold">
                                <i class="bi bi-person-fill me-1 text-primary"></i> Username, Email, atau Nomor Telepon
                            </label>
                            <input class="form-control form-control-lg" id="inputUsername" type="text" name="username" 
                                placeholder=email required 
                                value="<?= old('username') ?>"
                            />
                        </div>

                        <!-- Password Input -->
                        <div class="mb-5">
                            <label for="inputPassword" class="form-label text-dark fw-semibold">
                                <i class="bi bi-lock-fill me-1 text-primary"></i> Password
                            </label>
                            <input class="form-control form-control-lg" id="inputPassword" type="password" name="password" 
                                placeholder="Masukkan kata sandi Anda" required 
                            />
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid">
                            <!-- Tombol dibuat lebih tebal dan menarik perhatian -->
                            <button type="submit" class="btn btn-primary btn-lg shadow-lg fw-bold text-uppercase py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                            </button>
                        </div>
                        
                    <?= form_close() ?>
                </div>

                <!-- Footer Card yang lebih detail dan fungsional -->
                <div class="card-footer text-center py-4 bg-light border-top">
                    
                    <!-- Link Lupa Password menggunakan warna sekunder yang lebih kalem -->
                    <div class="small mb-2">
                        <a href="<?= base_url('forgot-password') ?>" class="text-info text-decoration-none fw-medium">Lupa Password Anda?</a>
                    </div>

                    <div class="small text-secondary">
                        Belum punya akun? 
                        <a href="<?= base_url('register') ?>" class="text-primary fw-bold text-decoration-none">Daftar Akun Baru!</a>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
