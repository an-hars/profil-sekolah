<?= $this->extend('admin/layout/main_layout') ?>

<?php // Judul Halaman ?>
<?= $this->section('title') ?>
    <?= ($event) ? 'Edit Event' : 'Tambah Event Baru' ?>
<?= $this->endSection() ?>

<?php // Konten Halaman ?>
<?= $this->section('content') ?>

<h1><?= ($event) ? 'Edit Event' : 'Tambah Event Baru' ?></h1>

<!-- Menampilkan Pesan Error Validasi -->
<?php if (session()->getFlashdata('errors')) : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Terjadi Kesalahan:</strong>
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        
        <?php 
        // Tentukan URL aksi form: create (jika baru) atau update (jika edit)
        $formAction = ($event) ? route_to('admin.events.update', $event['id']) : route_to('admin.events.create');
        
        // Tentukan nilai helper untuk form
        $eventTitle = old('title', $event['title'] ?? '');
        $eventDate  = old('event_date', $event['event_date'] ?? '');
        // Ganti nama variabel image. 'image_url' sekarang adalah path yang disimpan
        $eventImgPath = old('image_url', $event['image_url'] ?? '');
        $eventDesc  = old('description', $event['description'] ?? '');

        // Buat URL lengkap untuk gambar yang ada, jika ada
        $currentImageUrl = $eventImgPath ? base_url($eventImgPath) : 'https://via.placeholder.com/300x200?text=Preview';
        ?>

        <!-- PENTING: Tambahkan enctype untuk upload file -->
        <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <?php // Jika ini form edit, kita perlu method "PUT" ?>
            <?php if ($event) : ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <!-- Simpan path gambar lama untuk perbandingan di controller -->
            <input type="hidden" name="old_image_path" value="<?= esc($eventImgPath) ?>">

            <div class="row">
                <!-- Kolom Kiri: Input Utama -->
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Event</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?= esc($eventTitle) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="event_date" class="form-label">Tanggal Event</label>
                        <input type="datetime-local" class="form-control" id="event_date" name="event_date" 
                               value="<?= esc(str_replace(' ', 'T', $eventDate)) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="image_file" class="form-label">Upload Gambar Event</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" 
                               accept="image/png, image/jpeg, image/webp">
                        <div class="form-text">
                            Kosongkan jika tidak ingin mengubah gambar. (Max: 2MB)
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Preview Gambar -->
                <div class="col-md-5">
                    <label class="form-label">Image Preview</label>
                    <div class="text-center">
                        <img id="imagePreview" 
                             src="<?= esc($currentImageUrl, 'attr') ?>" 
                             alt="Image Preview" 
                             class="img-thumbnail" 
                             style="width: 100%; max-width: 300px; height: auto; aspect-ratio: 16/9; object-fit: cover;">
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="5"><?= esc($eventDesc) ?></textarea>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="<?= route_to('admin.events.index') ?>" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save-fill me-2"></i> 
                    <?= ($event) ? 'Perbarui Event' : 'Simpan Event' ?>
                </button>
            </div>
        </form>

    </div>
</div>

<?= $this->endSection() ?>

<?php // Tambahkan section 'scripts' untuk JS preview gambar ?>
<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image_file');
        const imagePreview = document.getElementById('imagePreview');

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Buat URL objek sementara untuk file yang dipilih
                    imagePreview.src = URL.createObjectURL(file);
                }
            });
        }

        // Pastikan layout Anda memuat section 'scripts' ini di bagian bawah <body>
        // Contoh di main_layout.php:
        // ...
        // <script src="..."></script>
        // <?= $this->renderSection('scripts') ?>
        // </body>
    });
</script>
<?= $this->endSection() ?>