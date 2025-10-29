<?= $this->extend('admin/layout/main_layout') ?>

<?php // Judul Halaman ?>
<?= $this->section('title') ?>
    <?= ($teacher) ? 'Edit Guru' : 'Tambah Guru Baru' ?>
<?= $this->endSection() ?>

<?php // Konten Halaman ?>
<?= $this->section('content') ?>

<?php 
    // Tentukan URL aksi form: create (jika baru) atau update (jika edit)
    $formAction = ($teacher) ? route_to('admin.teachers.update', $teacher['id']) : route_to('admin.teachers.create');
    
    // Tentukan nilai helper untuk form
    $teacherName     = old('name', $teacher['name'] ?? '');
    $teacherPosition = old('position', $teacher['position'] ?? '');
    $teacherBio      = old('bio', $teacher['bio'] ?? '');
    $teacherImgUrl   = base_url($teacher['image_url'] ?? 'https://placehold.co/600x400/eee/aaa?text=Preview');
?>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Menampilkan Pesan Sukses/Error -->
        <?php if (session()->getFlashdata('message')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger">
                <strong>Terjadi Kesalahan Validasi:</strong>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="card-title mb-0"><?= ($teacher) ? 'Edit Guru' : 'Tambah Guru Baru' ?></h5>
            </div>
            
            <!-- FORM MULAI -->
            <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <?php // Jika ini form edit, kita perlu method "PUT" ?>
                <?php if ($teacher) : ?>
                    <input type="hidden" name="_method" value="PUT">
                <?php endif; ?>

                <div class="card-body">
                    <div class="row">
                        <!-- Kolom Kiri: Input Data -->
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= esc($teacherName) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="position" class="form-label">Posisi / Jabatan</label>
                                <input type="text" class="form-control" id="position" name="position" 
                                       placeholder="Contoh: Dosen Teknik Informatika" 
                                       value="<?= esc($teacherPosition) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="bio" class="form-label">Biografi Singkat (Opsional)</label>
                                <textarea class="form-control" id="bio" name="bio" rows="10"><?= esc($teacherBio, 'raw') ?></textarea>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Upload Gambar -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="image_file" class="form-label">Gambar Guru</label>
                                <input class="form-control" type="file" id="image_file" name="image_file" 
                                       accept="image/png, image/jpeg, image/jpg, image/webp" 
                                       onchange="previewImage(event)">
                                <?php if($teacher): ?>
                                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Image Preview -->
                            <label class="form-label">Preview</label>
                            <div class="text-center">
                                <img id="imagePreview" 
                                     src="<?= esc($teacherImgUrl, 'attr') ?>" 
                                     class="img-thumbnail" 
                                     alt="Image preview"
                                     style="width: 100%; max-width: 300px; height: auto; aspect-ratio: 4/4; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-end">
                    <a href="<?= route_to('admin.teachers.index') ?>" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save-fill me-2"></i> 
                        <?= ($teacher) ? 'Perbarui Data' : 'Simpan Data' ?>
                    </button>
                </div>
            </form>
            <!-- FORM SELESAI -->

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<!-- Script untuk TinyMCE (Editor Teks) -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: 'textarea#bio',
        plugins: 'lists link autolink autoresize wordcount',
        toolbar: 'undo redo | bold italic | bullist numlist | link',
        menubar: false,
        height: 300,
        autoresize_bottom_margin: 15
    });

    // Script untuk preview gambar
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('imagePreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
<?= $this->endSection() ?>

