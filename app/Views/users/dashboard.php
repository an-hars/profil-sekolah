<?php 
// Menggunakan layout utama: app/Views/layouts/university_layout.php
?>
<?= $this->extend('users/layouts/university_layouts') ?>

<?php 
// Semua konten di bawah ini akan dimasukkan ke $this->renderSection('content') di layout
?>
<?= $this->section('content') ?>

<!-- FEATURE CARDS SECTION -->
<div class="container mb-5">
    <div class="row justify-content-center">
        <!-- Feature 1 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=🎓" alt="Icon" class="mb-3">
                <h6>Program Studi</h6>
            </div>
        </div>
        <!-- Feature 2 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=📚" alt="Icon" class="mb-3">
                <h6>Perpustakaan</h6>
            </div>
        </div>
        <!-- Feature 3 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=🏠" alt="Icon" class="mb-3">
                <h6>Asrama</h6>
            </div>
        </div>
        <!-- Tambahkan satu kartu fitur lagi untuk melengkapi baris 4 kolom -->
         <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="feature-card">
                <img src="https://via.placeholder.com/60x60?text=💻" alt="Icon" class="mb-3">
                <h6>Fasilitas Lab</h6>
            </div>
        </div>
    </div>
</div>

<!-- ACCREDITATION SECTION -->
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <!-- JUDUL DINAMIS -->
            <h2 class="fw-bold text-primary-dark">
                <?= esc($content['accreditation_title'] ?? 'Judul Akreditasi Belum Diisi') ?>
            </h2>
            
            <!-- DESKRIPSI DINAMIS -->
            <p class="text-secondary-dark lead">
                <?= nl2br(esc($content['accreditation_desc'] ?? 'Deskripsi belum diisi.')) ?>
            </p>
        </div>
        <div class="col-md-6 text-center">
            
            <!-- GAMBAR DINAMIS -->
            <!-- Pastikan admin mengupload nama file gambar (misal: gedung.jpg) ke database -->
            <img src="<?= base_url('images/' . ($content['accreditation_image'] ?? 'default.jpg')) ?>" 
                 alt="Accreditation" 
                 class="img-fluid rounded-lg shadow-2xl accreditation-img">
        </div>
    </div>
</div>

<!-- EVENTS CAROUSEL SECTION -->
<div class="bg-white py-5 mb-5 shadow-sm">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold text-primary-dark">Upcoming Events</h2>
        
        <?php 
            // Cek apakah $events ada dan memiliki item
            $eventCount = !empty($events) && is_array($events) ? count($events) : 0;
        ?>

        <div id="eventCarousel" class="carousel slide" data-bs-ride="<?= $eventCount > 1 ? 'carousel' : 'false' ?>">
            
            <div class="carousel-inner">
                <?php 
                if ($eventCount > 0): 
                    foreach ($events as $index => $event): 
                ?>
                    
                    <div class="carousel-item <?= ($index == 0) ? 'active' : '' ?>">
                        <div class="row justify-content-center"> 
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="card h-100 shadow-md card-hover-effect">
                                    <img src="<?= esc($event['image_url'], 'attr') ?>" 
                                         class="card-img-top" 
                                         alt="<?= esc($event['title'], 'attr') ?>" 
                                         style="object-fit: cover; height: 250px;">
                                    
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-bold"><?= esc($event['title']) ?></h5>
                                        <p class="card-text text-muted"><small class="text-muted"><?= esc($event['event_date']) ?></small></p>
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
                            <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                                <div class="card h-100 shadow-sm p-5 bg-light">
                                    <h5 class="card-title fw-bold">Belum Ada Acara Mendatang</h5>
                                    <p class="card-text mt-2">Silakan cek kembali nanti untuk acara terbaru.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; // Selesai pengecekan $events ?>
            </div> 
            
            <?php if ($eventCount > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-primary rounded-circle p-3" aria-hidden="true" style="opacity: 0.8;"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-primary rounded-circle p-3" aria-hidden="true" style="opacity: 0.8;"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="#" class="btn btn-lg btn-outline-primary rounded-pill px-5 fw-bold">View All Events</a>
        </div>
    </div>
</div>

<!-- VIDEO TOUR SECTION (Ini sudah dinamis dari kode lamamu, saya rapikan sedikit) -->
<div class="video-tour-section mb-5" 
     style="background-image: url('<?= base_url("images/" . ($content['video_bg'] ?? 'default_video_bg.jpg')) ?>'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="video-tour-content rounded shadow-lg">
            
            <h3 class="mb-4 fw-bold">
                <?= esc($content['video_title'] ?? 'Judul Video') ?>
            </h3>
            
            <!-- Untuk URL Video, biasanya perlu penanganan khusus jika admin input link youtube full -->
            <a href="<?= esc($content['video_url'] ?? '#') ?>" class="play-button text-decoration-none" data-bs-toggle="modal" data-bs-target="#videoModal">
                ▶️
            </a>
        </div>
    </div>
</div>

<!-- Modal Video (Pastikan iframe src-nya dinamis) -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0">
                <!-- SRC DARI DB -->
                <iframe width="100%" height="450" 
                        src="<?= esc($content['video_url']) ?>" 
                        frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>


<!-- TEACHERS SECTION -->
<div class="container my-5">
    <h2 class="text-center mb-5 fw-bold text-primary-dark">Our Expert Teachers</h2>
    <div class="row justify-content-center">

        <?php 
        // Cek apakah $teachers ada
        if (!empty($teachers) && is_array($teachers)):
            foreach ($teachers as $teacher):
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <!-- Tambahkan hover effect menggunakan class card-hover-effect -->
            <div class="card border-0 shadow-lg h-100 teacher-card card-hover-effect">
                <?php // Ganti 'image_url', 'name', 'position' sesuai nama kolom DB Anda ?>
                <img src="<?= esc($teacher['image_url'], 'attr') ?>" 
                     class="card-img-top teacher-img" 
                     alt="<?= esc($teacher['name'], 'attr') ?>" 
                     onerror="this.onerror=null;this.src='https://placehold.co/400x400/E0E7FF/1a4a85?text=Dosen'">
                <div class="card-body text-center p-4">
                    <h5 class="card-title fw-bold text-primary-dark"><?= esc($teacher['name']) ?></h5>
                    <?php if (!empty($teacher['position'])): ?>
                        <p class="card-text text-muted small"><?= esc($teacher['position']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php 
            endforeach; // Selesai looping guru
        ?>
        <?php else: ?>
            <div class="col-md-6 text-center"><p class="lead">Informasi guru akan segera tersedia.</p></div>
        <?php endif; // Selesai cek $teachers ?>
    </div>
</div>

<!-- PROJECTS GALLERY SECTION -->
<div class="container my-5">
    <h2 class="text-center mb-5 fw-bold text-primary-dark">Projects by Students</h2>
    <div class="row g-2 justify-content-center">

        <?php 
        // Cek apakah $projects ada
        if (!empty($projects) && is_array($projects)):
            foreach ($projects as $index => $project):
                // Logika untuk sudut bulat (rounded) - Tidak perlu lagi jika menggunakan g-2 (gap)
                // Hapus $roundedClass, biarkan default rounded pada img-fluid
        ?>
        <div class="col-lg-4 col-md-6 col-12 gallery-item overflow-hidden">
            <?php // Ganti 'image_url' dan 'alt_text' sesuai nama kolom DB Anda ?>
            
            <img src="<?= esc($project['image_url'], 'attr') ?>" 
                alt="<?= esc($project['alt_text'], 'attr') ?>" 
                class="img-fluid rounded-lg project-img">
        </div>
        <?php 
            endforeach; // Selesai looping proyek
        ?>
        <?php else: ?>
            <div class="col-12 text-center"><p class="lead">Proyek siswa akan segera ditampilkan.</p></div>
        <?php endif; // Selesai cek $projects ?>

    </div>
</div>
<?= $this->endSection() ?>
