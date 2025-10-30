<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?= $this->renderSection('title', 'Dashboard') ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Kustom untuk Admin (Diadaptasi dari admin.css) -->
    <style>
        :root {
            --primary-color: #0d6efd; /* Bootstrap primary blue */
            --sidebar-width: 260px;
            --topbar-height: 60px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; /* Light grey background */
        }

        /* Topbar styling for a cleaner look */
        .admin-topbar {
            height: var(--topbar-height);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid #e9ecef;
        }

        /* Sidebar structure for sticky and full height on desktop */
        .sidebar-wrapper {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            /* Space for the topbar */
            padding: var(--topbar-height) 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            transition: transform .3s ease-in-out;
            width: var(--sidebar-width);
            background-color: #212529; /* Dark background */
        }

        /* Content adjustment on desktop */
        @media (min-width: 768px) {
            .sidebar-wrapper {
                /* Desktop: Always visible, pushed down by the topbar */
                top: 0;
                height: 100vh;
            }
            .main-content {
                /* Shift the content over to make space for the sidebar */
                margin-left: var(--sidebar-width);
                padding-top: var(--topbar-height) !important;
            }
            .admin-topbar .navbar-brand {
                /* Match topbar brand width to sidebar width for alignment */
                width: var(--sidebar-width);
            }
            .admin-topbar .navbar-toggler {
                display: none; /* Hide toggle button on desktop */
            }
        }

        /* Styling for the Offcanvas on mobile (inherits from sidebar-wrapper) */
        @media (max-width: 767.98px) {
            .sidebar-wrapper {
                /* Reset padding on mobile offcanvas */
                padding-top: 0;
                width: 80vw;
            }
            .offcanvas-header {
                height: var(--topbar-height);
                background-color: #212529;
                color: white;
            }
            .offcanvas-body {
                padding-top: 0;
            }
            .main-content {
                padding-top: var(--topbar-height) !important;
            }
        }

        /* PENGUBAHAN WARNA: Link Default menjadi BIRU */
        .sidebar-menu .nav-link {
            color: var(--primary-color); /* Warna teks default menjadi Biru */
            padding: 10px 15px;
            border-radius: 8px; /* Rounded pill shape */
            margin-bottom: 5px;
            /* Tambahkan box-shadow untuk transisi hover */
            transition: background-color 0.2s, color 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 0 rgba(0, 0, 0, 0); /* Status awal tanpa shadow */
        }

        /* PERUBAHAN BARU: HOVER STATE - Teks tetap BIRU, Background dan Shadow muncul */
        .sidebar-menu .nav-link:hover {
            color: var(--primary-color); /* Teks tetap biru saat di-hover */
            background-color: rgba(255, 255, 255, 0.15); /* Background yang lebih jelas */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); /* Efek terangkat (subtle lift) */
        }

        /* ACTIVE STATE - Teks PUTIH, Background BIRU, Shadow muncul */
        .sidebar-menu .nav-link.active {
            color: #fff !important;
            background-color: var(--primary-color) !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.5); /* Shadow pada item aktif */
        }

        /* FIX VISIBILITY (SECTION TITLE) */
        .sidebar-section-title {
            font-size: 0.75rem;
            padding: 10px 15px 5px;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #adb5bd !important; /* Meningkatkan kontras ke abu-abu terang */
        }

        /* Main content header styling */
        .page-header {
            padding-top: 1.5rem;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }
    </style>
</head>
<body>

<!-- ===== 1. TOPBAR (HEADER) ===== -->
<header class="navbar navbar-expand-lg navbar-light bg-white admin-topbar sticky-top">
    <div class="container-fluid">
        
        <!-- Judul/Brand - Terlihat di Mobile dan Desktop -->
        <a class="navbar-brand px-3 fs-6 fw-bold text-dark" href="<?= base_url('admin/dashboard') // Menggunakan base_url ?>">
            <i class="bi bi-shield-lock-fill me-2 text-primary"></i>
            ADMIN PANEL
        </a>

        <!-- Tombol Toggle Sidebar (hanya untuk mobile/tablet) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigasi Kanan (Logout) - Hanya terlihat di Desktop/Tablet -->
        <div class="d-none d-md-flex navbar-nav ms-auto me-3">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 me-1 text-primary"></i>
                    Halo, <?= esc(session()->get('admin_username') ?? 'Admin') ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person-fill me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= base_url('admin/logout') // Menggunakan base_url, pastikan rute ini ada ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid">
    <div class="row">

        <!-- ===== 2. SIDEBAR (NAVIGASI KIRI) - Desktop & Offcanvas Mobile ===== -->
        <!-- Menggunakan Offcanvas untuk Mobile, dan tampilan 'fixed' untuk Desktop -->
        <div id="sidebarMenu" class="offcanvas-md offcanvas-start sidebar-wrapper" tabindex="-1" aria-labelledby="sidebarMenuLabel">
            
            <!-- Header Offcanvas (Hanya di Mobile) -->
            <div class="offcanvas-header d-md-none">
                <h5 class="offcanvas-title" id="sidebarMenuLabel">Menu Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
            </div>
            
            <!-- Body Offcanvas / Konten Sidebar -->
            <div class="offcanvas-body d-md-flex flex-column p-3 sidebar-menu">
                
                <ul class="nav nav-pills flex-column mb-auto">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/dashboard') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/dashboard') !== false || current_url() == base_url('admin')) ? 'active' : '' ?>">
                            <i class="bi bi-grid-fill me-2"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- Section Title: Konten Website -->
                    <li class="nav-item mt-2">
                        <span class="sidebar-section-title text-uppercase small fw-bold">Konten Website</span>
                    </li>
                    
                    <!-- Link Events -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/events') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/events') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-calendar-event-fill me-2"></i> Kelola Events
                        </a>
                    </li>

                    <!-- Link Teachers -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/teachers') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/teachers') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-person-badge-fill me-2"></i> Kelola Teachers
                        </a>
                    </li>

                    <!-- Link Projects -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/projects') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/projects') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-lightbulb-fill me-2"></i> Kelola Projects
                        </a>
                    </li>
                    
                    <!-- Link Faculties -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/faculties') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/faculties') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-building-fill me-2"></i> Kelola Faculties
                        </a>
                    </li>
                    
                    <!-- Section Title: Lainnya -->
                    <li class="nav-item mt-2">
                        <span class="sidebar-section-title text-uppercase small fw-bold">Lainnya</span>
                    </li>

                    <!-- Link User -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/users') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/users') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-people-fill me-2"></i> Kelola User
                        </a>
                    </li>

                    <!-- Link Rangking -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/leaderboard_view') // Menggunakan base_url, rute yang benar ?>" 
                           class="nav-link <?= (strpos(current_url(), '/admin/leaderboard_view') !== false) ? 'active' : '' ?>">
                            <i class="bi bi-graph-up-arrow me-2"></i> Rangking ICB
                        </a>
                    </li>
                </ul>

                <hr class="text-white-50">
                
                <!-- Link Lihat Website -->
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <!-- Link ini juga menggunakan .nav-link sehingga mengikuti gaya hover default (teks biru, background transparan) -->
                        <a href="<?= base_url('/') ?>" class="nav-link" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-2"></i> Lihat Website
                        </a>
                    </li>
                </ul>

                <!-- Logout di Mobile (Tambahan untuk Offcanvas) -->
                <ul class="nav nav-pills flex-column mt-auto d-md-none">
                    <li><hr class="text-white-50"></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdownMobile" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-5 me-1"></i>
                            Halo, <?= esc(session()->get('admin_username') ?? 'Admin') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow" aria-labelledby="navbarDropdownMobile">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person-fill me-2"></i> Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= base_url('admin/logout') ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>

        <!-- ===== 3. KONTEN UTAMA (KANAN) ===== -->
        <!-- Penggunaan col-md-auto untuk mobile, dan main-content custom CSS untuk desktop -->
        <main class="col-md-auto col-lg-auto px-md-4 main-content">
            
            <!-- Header Halaman (Breadcrumb/Judul) -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center page-header">
                <h1 class="h2"><?= $this->renderSection('title', 'Dashboard') ?></h1>
            </div>

            <!-- Di sinilah konten dari view lain akan dimasukkan -->
            <?= $this->renderSection('content') ?>

            <!-- Footer Konten -->
            <footer class="admin-footer pt-4 my-md-5 pt-md-5 border-top">
                <div class="container-fluid text-center text-muted">
                    <small>&copy; <?= date('Y') ?> <?= esc(session()->get('admin_username') ?? 'Tim Anda') ?> - Admin Panel</small>
                </div>
            </footer>
        </main>
    </div>
</div>

<!-- Bootstrap 5 JS (Bundle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- (Opsional) JS Kustom Admin -->
<script>
    // Di sini bisa ditambahkan JS untuk fungsionalitas kustom
</script>

<!-- Section untuk scripts khusus per halaman (seperti TinyMCE, Chart.js, dll) -->
<?= $this->renderSection('scripts') ?> 

</body>
</html>
