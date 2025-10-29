<?php 
// Menggunakan layout utama: app/Views/layouts/university_layout.php
?>
<?= $this->extend('layouts/university_layout') ?>

<?php 
// Semua konten di bawah ini akan dimasukkan ke $this->renderSection('content') di layout
?>
<?= $this->section('content') ?>

<!-- Bagian ini masih statis, bisa Anda buat dinamis dengan cara yang sama jika perlu -->
<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=🎓" alt="Icon" class="mb-3">
                <h6>Program Studi</h6>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=📚" alt="Icon" class="mb-3">
                <h6>Perpustakaan</h6>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=🏠" alt="Icon" class="mb-3">
                <h6>Asrama</h6>
            </div>
        </div>
    </div>
</div>

<!-- Bagian ini juga masih statis -->
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2>We are accredited since 12 years</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <a href="#" class="btn btn-primary">Read More</a>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://via.placeholder.com/400x300?text=Accreditation+Image" alt="Accreditation" class="img-fluid rounded shadow-lg">
        </div>
    </div>
</div>

<!-- =========== BAGIAN ACARA (EVENTS) DINAMIS ============ -->
<div class="bg-white py-5 mb-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Upcoming Events</h2>
        <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
            
            <div class="carousel-inner">
                <?php 
                // Cek apakah $events ada dan tidak kosong (dikirim dari Controller)
                if (!empty($events) && is_array($events)): 
                    foreach ($events as $index => $event): 
                ?>
                    
                    <div class="carousel-item <?= ($index == 0) ? 'active' : '' ?>">
                        <div class="row justify-content-center">
                            <div class="col-10 col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm" style="border: none; border-radius: 12px;">
                                    
                                    <?php // Ganti 'image_url', 'title', 'event_date' sesuai nama kolom DB Anda ?>
                                    <img src="<?= esc($event['image_url'], 'attr') ?>" 
                                         class="card-img-top" 
                                         alt="<?= esc($event['title'], 'attr') ?>" 
                                         style="border-top-left-radius: 12px; border-top-right-radius: 12px; object-fit: cover; height: 200px;">
                                    
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-bold"><?= esc($event['title']) ?></h5>
                                        <p class="card-text"><small class="text-muted"><?= esc($event['event_date']) ?></small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php 
                    endforeach; // Selesai perulangan 
                ?>
                <?php else: ?>
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-10 col-md-6 col-lg-4 text-center">
                                <div class="card h-100 shadow-sm p-4" style="border: none; border-radius: 12px;">
                                    <h5 class="card-title fw-bold">Belum Ada Acara</h5>
                                    <p class="card-text mt-2">Silakan cek kembali nanti.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; // Selesai pengecekan $events ?>
            </div> 
            
            <?php if (!empty($events) && count($events) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: rgba(0, 0, 0, 0.5); border-radius: 50%; padding: 10px;"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: rgba(0, 0, 0, 0.5); border-radius: 50%; padding: 10px;"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4 pt-3">
            <a href="#" class="btn btn-outline-primary rounded-pill px-4">View All Events</a>
        </div>
    </div>
</div>
<!-- =========== AKHIR BAGIAN ACARA (EVENTS) ============ -->

<!-- Bagian ini statis -->
<div class="video-tour-section mb-5" style="background-image: url('https://via.placeholder.com/1200x400?text=Video+Background'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="video-tour-content rounded">
            <h3 class="mb-4">University Video Tour</h3>
            <a href="#" class="play-button text-decoration-none" data-bs-toggle="modal" data-bs-target="#videoModal">
                ▶️
            </a>
        </div>
    </div>
</div>

<!-- =========== BAGIAN FAKULTAS (FACULTIES) DINAMIS ============ -->
<div class="container text-center my-5">
    <h2 class="mb-4">Faculties</h2>
    <div class="row">
        <?php 
        // Cek apakah $faculties ada
        if (!empty($faculties) && is_array($faculties)):
            foreach ($faculties as $faculty):
        ?>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm feature-card">
                <?php // Ganti 'icon_url' dan 'name' sesuai nama kolom DB Anda ?>
                <img src="<?= esc($faculty['icon_url'], 'attr') ?>" alt="<?= esc($faculty['name'], 'attr') ?>" class="mb-3">
                <h6><?= esc($faculty['name']) ?></h6>
            </div>
        </div>
        <?php 
            endforeach; // Selesai looping fakultas
        ?>
        <?php else: ?>
            <div class="col-12"><p>Informasi fakultas akan segera tersedia.</p></div>
        <?php endif; // Selesai cek $faculties ?>
    </div>
</div>
<!-- =========== AKHIR BAGIAN FAKULTAS (FACULTIES) ============ -->

<!-- =========== BAGIAN GURU (TEACHERS) DINAMIS ============ -->
<div class="container my-5">
    <h2 class="text-center mb-4">Our Expert Teachers</h2>
    <div class="row justify-content-center">

        <?php 
        // Cek apakah $teachers ada
        if (!empty($teachers) && is_array($teachers)):
            foreach ($teachers as $teacher):
        ?>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <?php // Ganti 'image_url', 'name', 'position' sesuai nama kolom DB Anda ?>
                <img src="<?= esc($teacher['image_url'], 'attr') ?>" class="card-img-top" alt="<?= esc($teacher['name'], 'attr') ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= esc($teacher['name']) ?></h5>
                    <?php if (!empty($teacher['position'])): ?>
                        <p class="card-text text-muted"><?= esc($teacher['position']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php 
            endforeach; // Selesai looping guru
        ?>
        <?php else: ?>
            <div class="col-md-6 text-center"><p>Informasi guru akan segera tersedia.</p></div>
        <?php endif; // Selesai cek $teachers ?>
    </div>
</div>
<!-- =========== AKHIR BAGIAN GURU (TEACHERS) ============ -->


<!-- =========== BAGIAN PROYEK (PROJECTS) DINAMIS ============ -->
<div class="container my-5">
    <h2 class="text-center mb-4">Projects by Students</h2>
    <div class="row g-2">

        <?php 
        // Cek apakah $projects ada
        if (!empty($projects) && is_array($projects)):
            foreach ($projects as $index => $project):
                // Logika untuk sudut bulat (rounded)
                $roundedClass = '';
                if ($index == 0) $roundedClass = 'rounded-start';
                if ($index == (count($projects) - 1)) $roundedClass = 'rounded-end';
        ?>
        <div class="col-md-4 col-6 gallery-item overflow-hidden">
            <?php // Ganti 'image_url' dan 'alt_text' sesuai nama kolom DB Anda ?>
            <img src="<?= esc($project['image_url'], 'attr') ?>" 
                 alt="<?= esc($project['alt_text'], 'attr') ?>" 
                 class="img-fluid <?= $roundedClass ?>">
        </div>
        <?php 
            endforeach; // Selesai looping proyek
        ?>
        <?php else: ?>
            <div class="col-12 text-center"><p>Proyek siswa akan segera ditampilkan.</p></div>
        <?php endif; // Selesai cek $projects ?>
s
    </div>
</div>
<!-- =========== AKHIR BAGIAN PROYEK (PROJECTS) ============ -->

<?= $this->endSection() ?>
