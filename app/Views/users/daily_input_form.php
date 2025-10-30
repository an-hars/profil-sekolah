<?php 
// File: app/Views/users/daily_input_form.php
// Versi ini menggunakan Bootstrap 5 (dari layout)
?>
<?= $this->extend('users/layouts/university_layouts') ?>

<?= $this->section('content') ?>

<!-- Script JS untuk navigasi tanggal -->
<script>
    // Fungsi untuk memuat ulang halaman dengan tanggal yang dipilih
    function changeDate(date) {
        // Pastikan input tanggal tidak kosong
        if (date) {
            // PENTING: Menggunakan 'student/daily-input' (dengan dash) agar sesuai dengan rute utama
            window.location.href = '<?= base_url('student/daily-input') ?>?date=' + date;
        }
    }
</script>

<!-- Konten utama formulir (menggunakan Bootstrap 'container') -->
<div class="container">
    
    <!-- 
      KARTU UTAMA FORMULIR
      Menggunakan Bootstrap 'card', 'shadow-lg', dan CSS kustom 'icb-card-header'
    -->
    <div class="card shadow-lg icb-card-header" style="max-width: 900px; margin: auto;">
        
        <!-- HEADER FORMULIR (Judul ICB) -->
        <div class="card-header bg-white border-bottom-0 p-4 p-md-5">
            <h1 class="d-flex align-items-center justify-content-center text-center h3 fw-bold text-primary">
                <i class="fas fa-seedling me-3 text-success h2 mb-0"></i>
                <span>Islamic Character Building (ICB)</span>
            </h1>
            <p class="text-center text-muted h6 mt-2 fw-light mb-0">
                Jurnal Karakter Harian Siswa
            </p>
        </div>

        <!-- 
          BAGIAN INFORMASI & TANGGAL
          Menggunakan Bootstrap 'row' dan 'col' (Grid)
        -->
        <div class="card-body p-4 p-md-5 pt-0">
            <div class="row g-3 mb-4">
                
                <!-- Kolom 1: Info Siswa -->
                <div class="col-md-4">
                    <div class="icb-info-box">
                        <label class="form-label small text-muted mb-0">Siswa</label>
                        <p class="h5 fw-bold text-primary text-truncate mb-0"><?= esc($studentName) ?></p>
                    </div>
                </div>
                
                <!-- Kolom 2: Pemilih Tanggal -->
                <div class="col-md-4">
                    <div class="icb-info-box">
                        <label for="activity_date_picker" class="form-label small text-muted mb-1">Ganti Tanggal Input</label>
                        <input 
                            type="date" 
                            id="activity_date_picker" 
                            name="activity_date_picker" 
                            value="<?= esc($activityDate) ?>"
                            onchange="changeDate(this.value)"
                            class="form-control"
                            max="<?= date('Y-m-d') ?>"
                        >
                    </div>
                </div>
                
                <!-- Kolom 3: Info Deadline & Tanggal Aktif -->
                <div class="col-md-4">
                    <div class="icb-info-box bg-white">
                        <label class="form-label small text-muted mb-0">Tanggal Aktif (Dilihat)</label>
                        <p class="h5 fw-bold text-dark d-flex align-items-center mb-1">
                            <i class="far fa-calendar-alt me-2 text-warning"></i> <?= date('d F Y', strtotime($activityDate)) ?>
                        </p>
                        <label class_="form-label small text-danger fw-bold mb-0">Batas Waktu Input</label>
                        <p class="small fw-bold text-danger mb-0"><?= esc($deadlineText) ?></p>
                    </div>
                </div>
            </div>

            <!-- Notifikasi (Alerts Bootstrap) -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <!-- FORM INPUT UTAMA -->
            <form method="post" action="<?= base_url('student/daily-input/submit') ?>" class="<?= $isInputAllowed ? '' : 'opacity-75' ?>">
                 <input type="hidden" name="activity_date" value="<?= esc($activityDate) ?>">
                <!-- 
                  Wrapper Tabel (Bootstrap 'table-responsive')
                -->
                <div class="table-responsive shadow-sm rounded border">
                    <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
                        
                        <!-- Header Tabel (Bootstrap 'table-primary') -->
                        <thead class="table-primary">
                            <tr>
                                <th scope="col" class="p-3">Kegiatan Karakter</th>
                                <th scope="col" class="text-center p-3" style="width: 120px;">Nilai Max</th>
                                <th scope="col" class="text-center p-3" style="width: 200px;">Skor Input (0 - Max)</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php 
                            $currentGroup = '';
                            $groupIcons = [
                                'Rajin Sholat' => 'fas fa-mosque',
                                'Cinta Al Qur\'an' => 'fas fa-book-reader',
                                'Si Dermawan & Sayang Ortu' => 'fas fa-hand-holding-heart',
                                'Hebat dan Mandiri' => 'fas fa-running',
                            ];
                            ?>
                            
                            <?php foreach ($activityMap as $code => $maxScore): 
                                $activityName = ucwords(str_replace('_', ' ', $code));

                                // Logic grouping (Tidak berubah)
                                $newGroup = '';
                                if (strpos($code, 'sholat') !== false) $newGroup = 'Rajin Sholat';
                                elseif (strpos($code, 'mengaji') !== false || strpos($code, 'murajaah') !== false) $newGroup = 'Cinta Al Qur\'an';
                                elseif (strpos($code, 'ortu') !== false || strpos($code, 'shodaqah') !== false) $newGroup = 'Si Dermawan & Sayang Ortu';
                                else $newGroup = 'Hebat dan Mandiri';
                                
                                // Baris Header Grup (CSS Kustom 'icb-group-header')
                                if ($newGroup !== $currentGroup):
                                    $currentGroup = $newGroup;
                            ?>
                            <tr class="icb-group-header">
                                <td colspan="3" class="p-3">
                                    <i class="<?= $groupIcons[$currentGroup] ?? 'fas fa-tags' ?> me-2"></i> 
                                    <?= $currentGroup ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                            
                            <!-- Baris Item Kegiatan -->
                            <tr class="bg-white">
                                <!-- Kolom Nama Kegiatan -->
                                <td class="p-3 ps-4">
                                    <?= $activityName ?>
                                </td>
                                
                                <!-- Kolom Nilai Max -->
                                <td class="text-center text-primary fw-bold h5 mb-0"><?= $maxScore ?></td>
                                
                                <!-- Kolom Skor Input -->
                                <td class="text-center">
                                    <?php 
                                    $currentScore = isset($existingScores[$code]) ? $existingScores[$code] : 0;
                                    ?>
                                    <input 
                                        type="number" 
                                        name="<?= $code ?>" 
                                        value="<?= $currentScore ?>"
                                        min="0"
                                        max="<?= $maxScore ?>"
                                        class="form-control form-control-lg icb-input-score mx-auto"
                                        <?= $isInputAllowed ? '' : 'disabled' ?>
                                    >
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Aksi (Style Bootstrap) -->
                <div class="mt-4 d-flex justify-content-end">
                    <?php if ($isInputAllowed): ?>
                        <!-- Tombol SIMPAN (Biru) -->
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm d-flex align-items-center">
                            <i class="fas fa-save me-2"></i> SIMPAN & KIRIM DATA
                        </button>
                    <?php else: ?>
                        <!-- (FIX) Tombol Disabled (Abu-abu, teks gelap) -->
                        <button type="button" disabled class="btn btn-lg icb-button-disabled d-flex align-items-center">
                            <i class="fas fa-lock me-2"></i> JENDELA INPUT DITUTUP
                        </button>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- Catatan Kaki -->
            <div class="mt-5 pt-4 border-top text-center">
                <p class="text-muted small"><i class="fas fa-info-circle me-1"></i> Sistem ini mendukung pengisian data berdasarkan periode waktu yang ditentukan.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

