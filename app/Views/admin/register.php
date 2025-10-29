<?php 
// File ini akan menggunakan layout 'university_layout'
// Asumsi layout ini ada di app/Views/layouts/university_layout.php
?>
<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Kustom dari template kamu */
    :root {
        --primary-color: #4682b4; /* Steel Blue untuk Primary */
        --dark-panel: #383151;   /* Warna Ungu Gelap dari Gambar */
    }
    .card-split-container {
        border-radius: 1.5rem !important;
        overflow: hidden;
    }
    .login-right-panel {
        background-color: var(--dark-panel);
        color: white;
        position: relative;
        overflow: hidden;
    }
    .login-right-panel::before {
        content: '';
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
        animation: subtle-pulse 10s infinite alternate;
    }
    @keyframes subtle-pulse {
        from { transform: scale(1); opacity: 0.5; }
        to { transform: scale(1.1); opacity: 0.8; }
    }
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
        border-radius: 0.75rem;
    }
    .explorer-illustration {
        width: 250px;
        height: 250px;
        max-width: 80%;
        border-radius: 1rem;
        object-fit: contain;
        animation: float 4s ease-in-out infinite;
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
</style>

<div class="container my-5 py-md-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-2xl border-0 card-split-container d-flex flex-row">
                
                <div class="col-md-7 p-4 p-lg-5 bg-white">
                    
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-1 text-primary">Create Admin Account</h1>
                        <p class="mb-0 small text-secondary">Daftar untuk mulai mengelola website.</p>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <div><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <div><?= session()->getFlashdata('error') ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($errors)): ?>
                        <div class="alert alert-warning p-2">
                            <ul class="mb-0 ps-3 small">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?= form_open(route_to('admin.register')) ?>
                        
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label text-dark fw-semibold small">USERNAME</label>
                            <input class="form-control form-control-lg" id="inputUsername" type="text" name="username" 
                                placeholder="e.g., admin_sekolah" required 
                                value="<?= old('username') ?>"
                            />
                        </div>

                        <div class="mb-3">
                            <label for="inputEmail" class="form-label text-dark fw-semibold small">EMAIL</label>
                            <input class="form-control form-control-lg" id="inputEmail" type="email" name="email" 
                                placeholder="admin@sekolah.com" required 
                                value="<?= old('email') ?>"
                            />
                        </div>

                        <div class="mb-3">
                            <label for="inputPassword" class="form-label text-dark fw-semibold small">PASSWORD</label>
                            <input class="form-control form-control-lg" id="inputPassword" type="password" name="password" 
                                placeholder="Minimal 8 karakter" required 
                            />
                        </div>
                        
                        <div class="mb-4">
                            <label for="inputPasswordConfirm" class="form-label text-dark fw-semibold small">KONFIRMASI PASSWORD</label>
                            <input class="form-control form-control-lg" id="inputPasswordConfirm" type="password" name="password_confirm" 
                                placeholder="Ulangi password Anda" required 
                            />
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-lg btn-blue-gradient fw-bold text-uppercase py-3">
                                DAFTAR
                            </button>
                        </div>
                        
                    <?= form_close() ?>
                    
                    <div class="text-center small text-secondary pt-3 border-top">
                        <div class="mt-2">
                            Sudah punya akun? 
                            <a href="<?= route_to('admin.login') ?>" class="text-primary fw-bold text-decoration-none">Login di sini!</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 d-none d-md-block p-0 login-right-panel">
                    <div class="h-100 d-flex flex-column justify-content-center align-items-center p-4 text-center">
                        <img src="https://placehold.co/250x250/2E2A40/FFFFFF?text=ADMIN" 
                             alt="Ilustrasi Admin" 
                             class="explorer-illustration shadow-lg"
                        />
                        <h4 class="mt-4 fw-bold text-white">Admin Panel</h4>
                        <p class="small opacity-75">Kelola konten website Anda.</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>