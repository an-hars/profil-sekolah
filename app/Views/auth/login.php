<?php 
// Pastikan Form Helper sudah dimuat di Controller sebelum memanggil view ini.
// (Contoh: di Controller Auth.php, tambahkan helper(['form']);)
?>
<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Kustom untuk Mencapai Efek Visual Gambar */
    :root {
        --primary-color: #4682b4; /* Steel Blue untuk Primary */
        --dark-panel: #383151;   /* Warna Ungu Gelap dari Gambar */
    }
    
    .card-split-container {
        border-radius: 1.5rem !important; /* Sudut lebih melengkung */
        overflow: hidden;
    }
    
    .login-right-panel {
        background-color: var(--dark-panel);
        color: white;
        position: relative;
        overflow: hidden;
        /* Simple animation effect for the background */
    }

    /* Animasi Pulsating Light (opsional, untuk efek dinamis) */
    .login-right-panel::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
        animation: subtle-pulse 10s infinite alternate;
    }
    @keyframes subtle-pulse {
        from { transform: scale(1); opacity: 0.5; }
        to { transform: scale(1.1); opacity: 0.8; }
    }

    /* Tombol Gradient Biru yang Halus */
    .btn-blue-gradient {
        background: linear-gradient(135deg, #74a8d4 0%, var(--primary-color) 100%);
        border: none;
        color: white;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 10px rgba(70, 130, 180, 0.3);
    }
    .btn-blue-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(70, 130, 180, 0.5);
        filter: brightness(1.1);
        color: white;
    }

    .form-control-lg {
        border-radius: 0.75rem; /* Menjaga input tetap membulat */
    }
    
    /* Style untuk Ilustrasi PNG */
    .explorer-illustration {
        width: 250px; /* Ukuran besar untuk efek visual */
        height: 250px;
        max-width: 80%; /* Responsif */
        border-radius: 1rem;
        object-fit: contain;
        animation: float 4s ease-in-out infinite; /* Animasi melayang */
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
</style>

<div class="container my-5 py-md-5">
    <div class="row justify-content-center">
        <!-- Menggunakan col-md-10 col-lg-8 untuk lebar total kontainer split-screen -->
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-2xl border-0 card-split-container d-flex flex-row">
                
                <!-- KIRI: FORM LOGIN (70% di desktop, 100% di mobile) -->
                <div class="col-md-7 p-4 p-lg-5 bg-white">
                    
                    <!-- Header Form Sesuai Gambar -->
                    <div class="text-center mb-5">
                        <h1 class="h3 fw-bold mb-1 text-primary">Sign in to discover the Earth!</h1>
                        <p class="mb-0 small text-secondary">Silakan masuk untuk mengakses akun eksplorasi Anda.</p>
                    </div>

                    <!-- 1. Menampilkan Error/Success Flashdata -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?= session()->getFlashdata('error') ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- 2. Menampilkan Error Validasi -->
                    <?php if (isset($errors)): ?>
                        <div class="alert alert-warning">
                            <ul class="mb-0 ps-3 small">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?= form_open('/authenticate') ?>
                        
                        <!-- Username/Email/Nomor HP Input -->
                        <div class="mb-4">
                            <label for="inputUsername" class="form-label text-dark fw-semibold small">
                                EMAIL
                            </label>
                            <input class="form-control form-control-lg" id="inputUsername" type="text" name="username" 
                                placeholder="indiana.jones@discover.com" required 
                                value="<?= old('username') ?>"
                            />
                        </div>

                        <!-- Password Input -->
                        <div class="mb-5">
                            <label for="inputPassword" class="form-label text-dark fw-semibold small">
                                PASSWORD
                            </label>
                            <input class="form-control form-control-lg" id="inputPassword" type="password" name="password" 
                                placeholder="Masukkan kata sandi Anda" required 
                            />
                        </div>

                        <!-- Tombol Submit Gradient -->
                        <div class="d-grid mb-5">
                            <button type="submit" class="btn btn-lg btn-blue-gradient fw-bold text-uppercase py-3">
                                SIGN IN
                            </button>
                        </div>
                        
                    <?= form_close() ?>
                    
                    <!-- Footer Link -->
                    <div class="text-center small text-secondary pt-3 border-top">
                        <a href="<?= base_url('forgot-password') ?>" class="text-info text-decoration-none fw-medium d-block mb-2">Lupa Password Anda?</a>
                        <div class="mt-2">
                            Belum punya akun? 
                            <a href="<?= base_url('register') ?>" class="text-primary fw-bold text-decoration-none">Daftar Akun Baru!</a>
                        </div>
                    </div>
                </div>

                <!-- KANAN: ILUSTRASI/GRAFIS (30% di desktop, disembunyikan di mobile) -->
                <div class="col-md-5 d-none d-md-block p-0 login-right-panel">
                    <div class="h-100 d-flex flex-column justify-content-center align-items-center p-4 text-center">
                        <!-- ILUSTRASI / GAMBAR (Digantikan dengan Placeholder PNG) -->
                        <!-- Ganti URL di bawah dengan tautan gambar PNG Anda -->
                        <img src="https://placehold.co/250x250/2E2A40/FFFFFF?text=EXPLORE" 
                             alt="Ilustrasi Eksplorasi" 
                             class="explorer-illustration shadow-lg"
                             onerror="this.onerror=null; this.src='https://placehold.co/250x250/5D5D7C/FFFFFF?text=ILUSTRASI';"
                        />
                        <!-- End Ilustrasi -->
                        <h4 class="mt-4 fw-bold text-white">Jelajahi Dunia</h4>
                        <p class="small opacity-75">Bergabunglah dengan petualangan ini!</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
