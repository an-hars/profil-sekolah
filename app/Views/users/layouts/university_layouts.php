<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'University Homepage' ?></title>
    
    <!-- 1. BOOTSTRAP 5 CSS (Untuk Header, Footer, Modal) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 2. GOOGLE FONTS (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- 3. FONT AWESOME (PENTING: Untuk ikon di form ICB seperti fa-save, fa-lock) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- 4. STYLE.CSS KUSTOM ANDA (jika ada) -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
 
    <!-- 
      5. CSS KUSTOM (PENGGANTI TAILWIND)
      Style ini ditambahkan untuk meniru tampilan Form ICB 
      menggunakan kelas Bootstrap.
    -->
    <style>
        /* Memberi border atas berwarna pada kartu ICB */
        .icb-card-header {
            border-top: 5px solid #0d6efd; /* Warna primer Bootstrap */
        }

        /* Mengatur info box (Siswa, Tanggal, Deadline) */
        .icb-info-box {
            background-color: #f8f9fa; /* Latar belakang abu-abu sangat muda */
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
            height: 100%;
        }
        
        /* Mengatur header grup di dalam tabel (misal: "Rajin Sholat") */
        .icb-group-header td {
            background-color: #e9ecef; /* Latar abu-abu muda */
            font-weight: bold;
            font-size: 1.1rem;
            color: #0a58ca; /* Teks primer-dark Bootstrap */
        }

        /* Mengatur kotak input skor di tabel */
        .icb-input-score {
            max-width: 100px;
            text-align: center;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        /* Memperbaiki kontras tombol disabled */
        .icb-button-disabled {
            background-color: #ced4da;
            border-color: #ced4da;
            color: #6c757d !important; /* Teks abu-abu gelap agar terbaca */
        }

        /* Memastikan body menggunakan font yang kita inginkan */
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    
</head>
<body>

    <!-- 
      HEADER ANDA DIMUAT DI SINI
      (Pastikan path ini benar sesuai struktur folder Anda)
    -->
    <?= $this->include('users/templates/university_header') ?>
    
    <main class="bg-light py-5">
        <!-- Di sinilah Form ICB (File 2) akan ditampilkan -->
        <?= $this->renderSection('content') ?>
    </main>
    
    <!-- Modal Video (dari kode Anda) -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <iframe width="100%" height="450" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- 
      FOOTER ANDA DIMUAT DI SINI
      (Asumsi path ini benar)
    -->
    <?= $this->include('users/templates/university_footer') ?>

    <!-- SKRIP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/script.js') ?>"></script>
</body>
</html>

