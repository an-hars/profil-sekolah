<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('title') ?>
   
    <?= ($project ?? null) ? 'Edit Proyek' : 'Tambah Proyek Baru' ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    function previewProjectImage(event) {
        const reader = new FileReader();
        const output = document.getElementById('imagePreview');
        const placeholder = document.getElementById('previewPlaceholder');
        
        reader.onload = function(){
            output.src = reader.result;
            output.style.display = 'block'; // Tampilkan elemen img
            if(placeholder) placeholder.style.display = 'none'; // Sembunyikan placeholder
        };
        
        if (event.target.files[0]) {
            // Jika ada file dipilih, baca filenya
            reader.readAsDataURL(event.target.files[0]);
        } else {
             // Jika batal memilih file (input file kosong)
            const oldImgPath = document.getElementById('old_image_path')?.value;
             if (oldImgPath) {
                 // Tampilkan gambar lama jika sedang mode edit
                 output.src = '<?= base_url() ?>' + oldImgPath;
                 output.style.display = 'block';
                 if (placeholder) placeholder.style.display = 'none';
             } else {
                 // Sembunyikan img jika tidak ada file & tidak ada gambar lama (mode tambah baru)
                 output.style.display = 'none'; 
                 if (placeholder) placeholder.style.display = 'flex'; // Tampilkan placeholder
             }
        }
    }
     // Panggil preview saat halaman edit dimuat (jika ada gambar lama)
    document.addEventListener("DOMContentLoaded", function() {
        const oldImgPath = document.getElementById('old_image_path')?.value;
        const output = document.getElementById('imagePreview');
        const placeholder = document.getElementById('previewPlaceholder');
        if(oldImgPath) {
            // Jika ada gambar lama, tampilkan
            output.src = '<?= base_url() ?>' + oldImgPath;
            output.style.display = 'block';
             if (placeholder) placeholder.style.display = 'none';
        } else {
            // Jika tidak ada gambar lama (mode tambah baru), sembunyikan img, tampilkan placeholder
            output.style.display = 'none';
            if (placeholder) placeholder.style.display = 'flex';
        }
    });
</script>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<?php 
// Menentukan apakah ini mode Edit atau Tambah Baru
$isEdit = ($project ?? null); 
// Menentukan URL action form (menggunakan base_url)
$formAction = $isEdit 
    ? base_url('admin/projects/update/' . $project['id']) 
    // Saat create, POST ke /admin/projects (tanpa /create atau /new)
    : base_url('admin/projects'); 
?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <!-- Menampilkan Pesan Flashdata (Sukses, Error Validasi, Error Umum) -->
        <?php if (session()->getFlashdata('message')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                 <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
         <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                 <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi Kesalahan Validasi:</strong>
                <ul class="mb-0 mt-2"> 
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
         <?php if (session()->getFlashdata('error')) : ?>
             <div class="alert alert-danger alert-dismissible fade show" role="alert">
                 <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

       
        <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?> 
            
            
            <?php if ($isEdit) : ?>
                <input type="hidden" name="_method" value="PUT"> 
                <input type="hidden" name="old_image_path" id="old_image_path" value="<?= esc($project['image_url'] ?? '') ?>">
            <?php endif; ?>

            <div class="card shadow-sm">
                 <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-image-fill me-2"></i>
                        <?= $isEdit ? 'Edit Detail Proyek' : 'Upload Gambar Proyek Baru' ?>
                    </h5>
                </div>
                <div class="card-body p-4"> 
                    
                     <div class="mb-4"> 
                        <label for="image_file" class="form-label fw-bold">Gambar Proyek <?= !$isEdit ? '<span class="text-danger">*</span>' : '' ?></label>
                        <input class="form-control form-control-lg" type="file" id="image_file" name="image_file" onchange="previewProjectImage(event)" accept="image/png, image/jpeg, image/webp" <?= !$isEdit ? 'required' : '' ?>>
                         <?php if ($isEdit): ?>
                            <div class="form-text text-muted mt-1"><i class="bi bi-info-circle"></i> Kosongkan jika tidak ingin mengganti gambar yang sudah ada.</div>
                        <?php else: ?>
                            <div class="form-text text-muted mt-1"><i class="bi bi-info-circle"></i> Wajib diisi. Ukuran maks 2MB (JPG, PNG, WEBP).</div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Preview Gambar</label>
                        
                         <div id="previewPlaceholder" class="img-thumbnail d-flex justify-content-center align-items-center bg-light" style="height: 300px; width: 100%; border-style: dashed; border-color: #ced4da;">
                            <span class="text-muted fs-5"><i class="bi bi-camera me-2"></i> Preview Akan Tampil Di Sini</span>
                        </div>
                         
                        <img id="imagePreview" src="#" alt="Preview Gambar Proyek" class="img-fluid img-thumbnail mt-2" style="max-height: 300px; display: none;"> 
                    </div>

                     <hr class="my-4"> 

             
                     <div class="mb-3">
                        <label for="title" class="form-label">Judul Proyek (Opsional)</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?= esc(old('title', $project['title'] ?? '')) ?>" placeholder="Misal: Robot Pengikut Garis V.2">
                        <div class="form-text">Jika diisi, akan tampil di bawah gambar galeri admin.</div>
                    </div>

                     <div class="mb-3">
                        <label for="alt_text" class="form-label">Teks Alternatif (Opsional, Baik untuk SEO)</label>
                        <input type="text" class="form-control" id="alt_text" name="alt_text" 
                               value="<?= esc(old('alt_text', $project['alt_text'] ?? '')) ?>" placeholder="Deskripsi singkat gambar, misal: Foto robot line follower berwarna biru sedang berjalan">
                        <div class="form-text">Deskripsi gambar untuk aksesibilitas dan SEO. Jika kosong, akan memakai Judul.</div>
                    </div>

                </div>
               
                <div class="card-footer text-end bg-body-tertiary"> 
                    
                    <a href="<?= base_url('admin/projects') ?>" class="btn btn-secondary me-2">
                         <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                  
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save-fill me-2"></i> 
                        <?= $isEdit ? 'Perbarui Proyek' : 'Simpan Proyek' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

