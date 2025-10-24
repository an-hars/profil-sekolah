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
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
