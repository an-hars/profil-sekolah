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
    
    <!-- CSS Kustom untuk Admin -->
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ===== 1. TOPBAR (HEADER) ===== -->
<header class="navbar navbar-dark bg-dark sticky-top shadow-sm p-3">
    <div class="container-fluid">
        
        <!-- Judul/Brand -->
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="<?= base_url('admin/dashboard') // Menggunakan base_url ?>">
            <i class="bi bi-shield-lock-fill me-2"></i>
            Admin Panel
        </a>

        <!-- Tombol Toggle Sidebar (untuk mobile/tablet) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigasi Kanan (Logout) -->
        <div class="navbar-nav ms-auto">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 me-1"></i>
                    Halo, <?= esc(session()->get('admin_username') ?? 'Admin') ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="navbarDropdown">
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

        <!-- ===== 2. SIDEBAR (NAVIGASI KIRI) ===== -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar offcanvas offcanvas-start text-white" data-bs-theme="dark" tabindex="-1">
            <div class="position-sticky pt-3 sidebar-sticky">
                
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="<?= base_url('admin/dashboard') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/dashboard') !== false || current_url() == base_url('admin')) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-grid-fill me-2"></i> Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item mt-2">
                        <span class="nav-link text-muted text-uppercase small fw-bold">Konten Website</span>
                    </li>
                    
                    <!-- Link Events -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/events') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/events') !== false) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-calendar-event-fill me-2"></i> Kelola Events
                        </a>
                    </li>

                    <!-- Link Teachers -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/teachers') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/teachers') !== false) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-person-badge-fill me-2"></i> Kelola Teachers
                        </a>
                    </li>

                    <!-- Link Projects -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/projects') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/projects') !== false) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-lightbulb-fill me-2"></i> Kelola Projects
                        </a>
                    </li>
                    
                    <!-- Link Faculties -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/faculties') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/faculties') !== false) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-building-fill me-2"></i> Kelola Faculties
                        </a>
                    </li>
                    
                    <li class="nav-item mt-2">
                        <span class="nav-link text-muted text-uppercase small fw-bold">Lainnya</span>
                    </li>

                    <!-- Link User -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/users') // Menggunakan base_url ?>"
                           class="nav-link <?= (strpos(current_url(), '/admin/users') !== false) ? 'active' : 'text-white' ?>">
                            <i class="bi bi-people-fill me-2"></i> Kelola User
                        </a>
                    </li>

                    <!-- Link Grafik -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/grafik') // Menggunakan base_url ?>" class="nav-link text-white">
                            <i class="bi bi-graph-up-arrow me-2"></i> Grafik ICB
                        </a>
                    </li>
                </ul>

                <hr>
                
                <ul class="nav nav-pills flex-column mb-2">
                     <li class="nav-item">
                        <a href="<?= base_url('/') ?>" class="nav-link text-white-50" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-2"></i> Lihat Website
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- ===== 3. KONTEN UTAMA (KANAN) ===== -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            
            <!-- Header Halaman (Breadcrumb/Judul) -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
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

