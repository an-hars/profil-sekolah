<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">TK</a>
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
                   <a href="<?= base_url('student/daily-input') ?>">ICB</a>

                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Biodata</a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="<?= base_url('login') ?>">Logout</a>
</li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero-section mb-5" style="background-image: url('<?= base_url('images/hero-bg.jpg') ?>');">
    <h1 class="display-5 text-center px-3">Education is the best key to success in life</h1>
</header>