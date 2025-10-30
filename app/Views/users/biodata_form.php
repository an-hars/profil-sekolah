<?php 
// File: app/Views/users/biodata_form.php
// Menggunakan layout user biasa
?>
<?= $this->extend('users/layouts/university_layouts') ?> 

<?= $this->section('title') ?>
    <?= $pageTitle ?? 'Biodata Siswa' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i> Lengkapi Biodata Siswa</h4>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                           <i class="fas fa-check-circle me-2"></i>
                           <div><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                           <i class="fas fa-exclamation-triangle me-2"></i>
                           <div><?= session()->getFlashdata('error') ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Menampilkan error validasi -->
                    <?php if (isset($validation) && $validation->getErrors()): ?>
                        <div class="alert alert-danger" role="alert">
                            <h5 class="alert-heading">Oops! Ada kesalahan:</h5>
                            <ul class="mb-0">
                                <?php foreach ($validation->getErrors() as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <!-- FORM BIODATA -->
                    <form action="<?= base_url('/student/biodata/save') ?>" method="post">
                        <?= csrf_field() ?> 

                        <!-- Input Nama Lengkap (Wajib) -->
                        <div class="mb-4">
                            <label for="full_name" class="form-label fw-bold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control form-control-lg <?= isset($validation) && $validation->hasError('full_name') ? 'is-invalid' : '' ?>" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="<?= old('full_name', $student['full_name'] ?? '') ?>" 
                                   required>
                            <?php if (isset($validation) && $validation->hasError('full_name')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('full_name') ?>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Masukkan nama lengkap siswa sesuai akta.</small>
                        </div>

                        <!-- Input NISN (Opsional) -->
                        <div class="mb-4">
                            <label for="nisn" class="form-label fw-bold">NISN (Nomor Induk Siswa Nasional)</label>
                            <input type="text" 
                                   class="form-control form-control-lg <?= isset($validation) && $validation->hasError('nisn') ? 'is-invalid' : '' ?>" 
                                   id="nisn" 
                                   name="nisn" 
                                   value="<?= old('nisn', $student['nisn'] ?? '') ?>">
                             <?php if (isset($validation) && $validation->hasError('nisn')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('nisn') ?>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Opsional. Masukkan NISN jika ada.</small>
                        </div>

                        <!-- Input Kelas (Opsional) -->
                        <div class="mb-4">
                            <label for="class" class="form-label fw-bold">Kelas</label>
                            <input type="text" 
                                   class="form-control form-control-lg <?= isset($validation) && $validation->hasError('class') ? 'is-invalid' : '' ?>" 
                                   id="class" 
                                   name="class" 
                                   value="<?= old('class', $student['class'] ?? '') ?>">
                             <?php if (isset($validation) && $validation->hasError('class')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('class') ?>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Opsional. Contoh: Kelas 1A, Kelas 2B.</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2">
                             <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i> Simpan Biodata
                            </button>
                            <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-secondary">
                                Kembali ke Dashboard
                            </a>
                        </div>

                    </form> 
                    <!-- AKHIR FORM -->

                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
