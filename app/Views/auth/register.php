<?php 

?>
<?= $this->extend('layouts/university_layout') ?>

<?php 

?>
<?= $this->section('content') ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Daftar Akun Baru</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php $errors = session()->getFlashdata('errors'); ?>
                    <?php if (isset($errors)): ?>
                        <div class="alert alert-warning">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= old('username') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pass_confirm" class="form-label">Ulangi Password</label>
                            <input type="password" class="form-control" id="pass_confirm" name="pass_confirm" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary mt-3">Daftar</button>
                        </div>
                    </form>

                </div>
                <div class="card-footer text-center">
                    Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>