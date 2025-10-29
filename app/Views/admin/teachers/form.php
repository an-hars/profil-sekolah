<?= $this->extend('admin/layout/main_layout') ?>

<?php // Judul Halaman ?>
<?= $this->section('title') ?>
    <?= ($teacher ?? null) ? 'Edit Guru' : 'Tambah Guru Baru' ?>
<?= $this->endSection() ?>

<?php // Script Khusus (untuk TinyMCE & Image Preview) ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: 'textarea#bio-editor',
        height: 250,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic forecolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
        content_style: 'body { font-family:Inter,sans-serif; font-size:16px }'
    });

    // Fungsi untuk Image Preview
    function previewImage(event) {
        var reader = new FileReader();
        var output = document.getElementById('imagePreview');
        
        reader.onload = function(){
            output.innerHTML = '<img src="' + reader.result + '" class="img-fluid img-thumbnail" style="max-height: 250px;">';
        };
        
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        } else {
            // Tampilkan gambar lama jika ada (saat edit)
            let oldImg = document.getElementById('old_image_path')?.value;
            if(oldImg) {
                output.innerHTML = '<img src="<?= base_url() ?>' + oldImg + '" class="img-fluid img-thumbnail" style="max-height: 250px;">';
            } else {
                output.innerHTML = '<div class="img-thumbnail d-flex justify-content-center align-items-center" style="height: 250px; width: 100%;"><span class="text-muted">Preview Gambar</span></div>';
            }
        }
    }
    
    // Tampilkan preview gambar lama saat halaman edit dimuat
    document.addEventListener("DOMContentLoaded", function() {
        let oldImg = document.getElementById('old_image_path')?.value;
        if(oldImg) {
            document.getElementById('imagePreview').innerHTML = '<img src="<?= base_url() ?>' + oldImg + '" class="img-fluid img-thumbnail" style="max-height: 250px;">';
        }
    });
</script>
<?= $this->endSection() ?>

<?php // Konten Halaman ?>
<?= $this->section('content') ?>

<?php 
// Menentukan data (jika ada) dan URL form action
$isEdit = ($teacher ?? null);

// ==== INI BAGIAN PENTING YANG HARUS DIPERIKSA ====
// Pastikan saat $isEdit false, action-nya adalah base_url('admin/teachers')
// BUKAN base_url('admin/teachers/new')
$formAction = $isEdit 
    ? base_url('admin/teachers/update/' . $teacher['id']) // Untuk Edit
    : base_url('admin/teachers'); // Untuk Create (Simpan Baru)
?>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Menampilkan Pesan Sukses/Error Validasi -->
        <?php if (session()->getFlashdata('message')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger">
                <strong>Terjadi Kesalahan:</strong>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- ==== FORM DENGAN ACTION YANG SUDAH DIPERIKSA ==== -->
        <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <?php // Jika ini form edit, kita perlu method "PUT" ?>
            <?php if ($isEdit) : ?>
                <input type="hidden" name="_method" value="PUT"> 
                <input type="hidden" name="old_image_path" id="old_image_path" value="<?= esc($teacher['image_url']) ?>">
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        <?= $isEdit ? 'Edit Data Guru' : 'Tambah Guru Baru' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Kolom Kiri: Input Teks -->
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= esc(old('name', $teacher['name'] ?? '')) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="position" class="form-label">Posisi / Jabatan</label>
                                <input type="text" class="form-control" id="position" name="position" 
                                       value="<?= esc(old('position', $teacher['position'] ?? '')) ?>" required>
                                <div class="form-text">Contoh: Dosen Teknik Informatika, Guru Besar Sejarah</div>
                            </div>

                            <div class="mb-3">
                                <label for="bio-editor" class="form-label">Biografi Singkat (Opsional)</label>
                                <textarea class="form-control" id="bio-editor" name="bio" rows="5"><?= esc(old('bio', $teacher['bio'] ?? '')) ?></textarea>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Upload Gambar -->
                        <div class="col-md-5">
                            <div class="mb-3">
                                <label for="image_file" class="form-label">Gambar Guru</label>
                                <input class="form-control" type="file" id="image_file" name="image_file" onchange="previewImage(event)">
                                <?php if ($isEdit): ?>
                                    <div class="form-text text-warning">Kosongkan jika tidak ingin mengganti gambar.</div>
                                <?php else: ?>
                                    <div class="form-text">Wajib diisi. Ukuran maks 2MB (jpg, png, webp).</div>
                                <?php endif; ?>
                            </div>

                            <label class="form-label">Preview Gambar</label>
                            <div id="imagePreview">
                                <?php if ($isEdit && !empty($teacher['image_url'])): ?>
                                    <img src="<?= base_url(esc($teacher['image_url'], 'attr')) ?>" class="img-fluid img-thumbnail" style="max-height: 250px;">
                                <?php else: ?>
                                    <div class="img-thumbnail d-flex justify-content-center align-items-center" style="height: 250px; width: 100%;">
                                        <span class="text-muted">Preview Gambar</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                     <a href="<?= base_url('admin/teachers') ?>" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save-fill me-2"></i> 
                        <?= $isEdit ? 'Perbarui Data' : 'Simpan Guru' ?>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<?= $this->endSection() ?>
