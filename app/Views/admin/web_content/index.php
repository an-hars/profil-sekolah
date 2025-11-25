    <?= $this->extend('admin/layout/main_layout') ?>

    <?php // Mengatur judul halaman (diambil dari controller) ?>
    <?= $this->section('title') ?>
        <?= esc($pageTitle ?? 'Admin Dashboard') ?>
    <?= $this->endSection() ?>

    <?php // Ini adalah konten utama halaman ?>
    <?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Edit Tampilan Halaman Depan</h6>
    </div>
    <div class="card-body">

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/web-content/update') ?>" method="post" enctype="multipart/form-data">
            
            <!-- SECTION 1: HERO BACKGROUND -->
            <h5 class="text-primary fw-bold mt-3 mb-3 border-bottom pb-2">1. Hero Section (Banner Atas)</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Background Saat Ini:</label><br>
                    <img src="<?= base_url('images/' . ($contents['hero_bg'] ?? 'default.jpg')) ?>" class="img-thumbnail" style="height: 150px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <label for="hero_bg" class="form-label">Ganti Background Hero</label>
                    <input class="form-control" type="file" id="hero_bg" name="hero_bg" accept="image/*">
                    <small class="text-muted">Disarankan ukuran 1920x600 px.</small>
                </div>
            </div>

            <!-- SECTION 2: ACCREDITATION -->
            <h5 class="text-primary fw-bold mt-5 mb-3 border-bottom pb-2">2. Section Akreditasi</h5>
            <div class="mb-3">
                <label class="form-label">Judul Akreditasi</label>
                <input type="text" class="form-control" name="accreditation_title" value="<?= esc($contents['accreditation_title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="accreditation_desc" rows="3"><?= esc($contents['accreditation_desc']) ?></textarea>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Gambar Saat Ini:</label><br>
                    <img src="<?= base_url('images/' . ($contents['accreditation_image'] ?? 'default.jpg')) ?>" class="img-thumbnail" style="height: 150px;">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Ganti Gambar Akreditasi</label>
                    <input class="form-control" type="file" name="accreditation_image" accept="image/*">
                </div>
            </div>

            <!-- SECTION 3: VIDEO TOUR -->
            <h5 class="text-primary fw-bold mt-5 mb-3 border-bottom pb-2">3. Section Video Tour</h5>
            <div class="mb-3">
                <label class="form-label">Judul Video</label>
                <input type="text" class="form-control" name="video_title" value="<?= esc($contents['video_title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Link Embed Youtube</label>
                <input type="text" class="form-control" name="video_url" value="<?= esc($contents['video_url']) ?>">
                <small class="text-muted">Contoh: https://www.youtube.com/embed/KODEVIDEO</small>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Background Video Saat Ini:</label><br>
                    <img src="<?= base_url('images/' . ($contents['video_bg'] ?? 'default.jpg')) ?>" class="img-thumbnail" style="height: 150px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Ganti Background Video</label>
                    <input class="form-control" type="file" name="video_bg" accept="image/*">
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<!-- Menu Tampilan Web -->
<li class="nav-item">
    <a href="<?= base_url('admin/web-content') ?>" 
       class="nav-link <?= (strpos(current_url(), 'admin/web-content') !== false) ? 'active' : '' ?>">
        <i class="bi bi-laptop me-2"></i> Tampilan Web
    </a>
</li>