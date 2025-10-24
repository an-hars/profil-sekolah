<?php 
// Menggunakan layout utama yang telah kita definisikan (asumsi path: app/Views/layouts/university_layout.php)
// Layout ini sudah memuat <head>, Topbar/Hero, Footer, dan scripts.
?>
<?= $this->extend('users/layouts/university_layouts') ?>

<?php 
// Bagian 'content' adalah tempat semua konten unik halaman ini akan diletakkan.
// Konten ini akan ditempatkan di dalam tag <main> pada university_layout.php.
?>
<?= $this->section('content') ?>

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

<div class="bg-white py-5 mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Upcoming Events</h2>
        <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <img src="https://via.placeholder.com/300x200?text=Event+1" class="card-img-top" alt="Event 1">
                                <div class="card-body">
                                    <h5 class="card-title">Seminar Teknologi Baru</h5>
                                    <p class="card-text"><small class="text-muted">18 Oktober 2025</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <img src="https://via.placeholder.com/300x200?text=Event+2" class="card-img-top" alt="Event 2">
                                <div class="card-body">
                                    <h5 class="card-title">Career Fair 2025</h5>
                                    <p class="card-text"><small class="text-muted">25 November 2025</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-outline-primary">View All Events</a>
        </div>
    </div>
</div>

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

<div class="container text-center my-5">
    <h2 class="mb-4">Faculties</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm feature-card">
                <img src="https://via.placeholder.com/80x80?text=📊" alt="Icon" class="mb-3">
                <h6>Business</h6>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm feature-card">
                <img src="https://via.placeholder.com/80x80?text=🔬" alt="Icon" class="mb-3">
                <h6>Engineering</h6>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm feature-card">
                <img src="https://via.placeholder.com/80x80?text=🌱" alt="Icon" class="mb-3">
                <h6>Agriculture</h6>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Our Expert Teachers</h2>
    <div class="row justify-content-center">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm">
                <img src="https://via.placeholder.com/300x400?text=Teacher+1" class="card-img-top" alt="Teacher 1">
                <div class="card-body text-center">
                    <h5 class="card-title">Dr. John Doe</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Projects by Students</h2>
    <div class="row g-2">
        <div class="col-md-4 col-6 gallery-item overflow-hidden">
            <img src="https://via.placeholder.com/600x400?text=Gallery+1" alt="Gallery 1" class="img-fluid rounded-start">
        </div>
        <div class="col-md-4 col-6 gallery-item overflow-hidden">
            <img src="https://via.placeholder.com/600x400?text=Gallery+2" alt="Gallery 2" class="img-fluid">
        </div>
        <div class="col-md-4 col-6 gallery-item overflow-hidden">
            <img src="https://via.placeholder.com/600x400?text=Gallery+3" alt="Gallery 3" class="img-fluid rounded-end">
        </div>
    </div>
</div>

<?= $this->endSection() ?>