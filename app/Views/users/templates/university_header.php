<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'Selamat Datang') ?> - Nama Sekolah Anda</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (Jika diperlukan) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts (Contoh: Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Kustom Anda (Misal: public/css/style.css) -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

    <style>
        /* CSS Tambahan untuk Animasi & Hover */
        body {
            font-family: 'Inter', sans-serif; /* Terapkan font */
        }

        /* Animasi fade-in */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .navbar-animated {
            animation: fadeIn 0.6s ease-out forwards;
        }

        .hero-animated {
            opacity: 0; /* Mulai dari transparan */
            animation: fadeIn 0.8s 0.3s ease-out forwards; /* Muncul setelah navbar */
            background-color: rgba(0, 0, 0, 0.4); /* Overlay gelap agar teks lebih jelas */
            background-blend-mode: overlay;
        }

        /* Hover effect untuk nav-link */
        .navbar-nav .nav-link {
            position: relative;
            transition: color 0.3s ease;
            padding-bottom: 0.5rem; /* Beri ruang untuk garis bawah */
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0; /* Mulai dari lebar 0 */
            height: 2px;
            background-color: var(--bs-primary); /* Warna garis bawah (sesuaikan) */
            transition: width 0.3s ease-out; /* Animasi lebar */
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 70%; /* Lebar garis saat hover/active */
        }

         /* Style tambahan untuk hero */
         .hero-section {
            background-size: cover;
            background-position: center;
            height: 60vh; /* Sesuaikan tinggi */
            display: flex;
            align-items: center;
            justify-content: center;
            color: white; /* Warna teks */
            text-shadow: 1px 1px 3px rgba(0,0,0,0.6); /* Bayangan teks */
        }
        .hero-section h1 {
             max-width: 800px; /* Batasi lebar teks */
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top navbar-animated"> 
    <div class="container">
        
        <a class="navbar-brand" href="<?= base_url('/') ?>">
          
            <!-- UBAH MENJADI SEPERTI INI (BENAR) -->
<img src="<?= base_url('images/tk-logo.png') ?>" alt="Logo " style="height: 60px; width: auto;">
        </a>
      

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= base_url('/') ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Programs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Events</a>
                </li>
                <li class="nav-item">
    <!-- PERBAIKAN: Tambahkan class="nav-link" -->
    <a class="nav-link" href="<?= base_url('student/daily-input') ?>">ICB</a>
</li>
               <li class="nav-item">
        <!-- PERBAIKI HREF DI SINI -->
        <a class="nav-link" href="<?= base_url('student/biodata') ?>">Biodata</a> 
    </li>
                <li class="nav-item">
    <a class="nav-link" href="<?= base_url('login') ?>">Logout</a>
</li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero-section mb-5" style="background-image: url('<?= base_url('images/santri.jfif') ?>');">
    <h1 class="display-5 text-center px-3">Education is the best key to success in life</h1>
</header>