<?= $this->extend('layouts/university_layout') ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="fw-light my-4">Buat Akun Sekolah Baru</h3>
                </div>
                <div class="card-body">
                    
                    <!-- Menampilkan Error Validasi -->
                    <?php if (isset($validation)): ?>
                        <div class="alert alert-danger">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <?= form_open('/store') ?>
                        
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Username</label>
                            <input class="form-control" id="inputUsername" type="text" name="username" value="<?= old('username') ?>" placeholder="Username unik (cth: john.doe)" required />
                        </div>
                        
                        <!-- FIELD BARU: Nama Lengkap -->
                        <div class="mb-3">
                            <label for="inputFullName" class="form-label">Nama Lengkap</label>
                            <input class="form-control" id="inputFullName" type="text" name="full_name" value="<?= old('full_name') ?>" placeholder="Nama lengkap Anda" required />
                        </div>
                        <!-- AKHIR FIELD BARU -->

                        <div class="mb-3">
                            <label for="inputPhoneNumber" class="form-label">Nomor Telepon</label>
                            <input class="form-control" id="inputPhoneNumber" type="tel" name="phone_number" value="<?= old('phone_number') ?>" placeholder="Contoh: 081234567890" required />
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="inputPassword" class="form-label">Password</label>
                                <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Minimal 8 karakter" required />
                            </div>
                            <div class="col-md-6">
                                <label for="inputConfirmPassword" class="form-label">Konfirmasi Password</label>
                                <input class="form-control" id="inputConfirmPassword" type="password" name="confirm_password" placeholder="Ketik ulang password" required />
                            </div>
                        </div>
                        
                        <div class="d-grid mt-4 mb-3">
                            <button type="submit" class="btn btn-success btn-lg">Daftar Akun</button>
                        </div>
                    <?= form_close() ?>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="<?= base_url('login') ?>">Sudah punya akun? Login!</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
