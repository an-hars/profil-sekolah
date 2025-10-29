<?php 
// File: app/Views/users/daily_input_form.php
// Menggunakan layout utama yang telah kita definisikan (asumsi: users/layouts/university_layouts.php)
?>
<?= $this->extend('users/layouts/university_layouts') ?>

<?= $this->section('content') ?>

<div class="container mx-auto p-4 md:p-10 lg:p-16">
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
    
    <!-- Mengubah max-w-5xl menjadi max-w-7xl agar lebih lebar, dan menyesuaikan shadow -->
    <div class="bg-white p-6 md:p-10 rounded-3xl shadow-2xl max-w-7xl mx-auto border-t-8 border-indigo-600/70">
        <div class="icb-header border-b border-gray-200 pb-5 mb-8">
            <h1 class="text-4xl font-extrabold text-indigo-800 text-center tracking-tight">
                <!-- Icon disesuaikan ukurannya menjadi text-3xl -->
                <i class="fas fa-seedling mr-3 text-green-500 text-3xl"></i> Islamic Character Building (ICB)
            </h1>
            <p class="text-center text-xl text-gray-500 mt-2 font-light">
                Jurnal Karakter Harian Siswa
            </p>
        </div>

        <!-- Bagian Informasi & Pemilihan Tanggal -->
        <div class="icb-info text-center mb-8 bg-indigo-50/70 p-5 rounded-xl border border-indigo-200/50">
            <p class="text-xl font-bold mb-3 text-indigo-900">
                Siswa: <span class="text-indigo-600"><?= esc($studentName) ?></span>
            </p>
            
            <div class="flex flex-col items-center justify-center space-y-4 md:flex-row md:space-x-8 md:space-y-0">
                <!-- Pemilih Tanggal -->
                <div class="flex items-center space-x-3 bg-white p-3 rounded-xl shadow-inner border border-gray-200">
                    <label for="activity_date_picker" class="font-semibold text-sm text-gray-700 whitespace-nowrap">Tanggal Input:</label>
                    <input 
                        type="date" 
                        id="activity_date_picker" 
                        name="activity_date_picker" 
                        value="<?= esc($activityDate) ?>"
                        onchange="changeDate(this.value)"
                        class="form-input border-2 border-indigo-300 rounded-lg p-2 text-base font-medium focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 cursor-pointer"
                        max="<?= date('Y-m-d') ?>"
                    >
                </div>
                
                <!-- Tanggal yang sedang dilihat -->
                <div class="font-extrabold text-2xl text-gray-800 p-3 bg-yellow-100 rounded-xl border-2 border-yellow-400 shadow-md">
                    <!-- Icon disesuaikan ukurannya menjadi text-xl -->
                    <i class="far fa-calendar-alt mr-2 text-yellow-600 text-xl"></i> <?= date('d F Y', strtotime($activityDate)) ?>
                </div>
            </div>
            
            <!-- Deadline Info -->
            <p class="text-sm text-red-700 font-semibold mt-5 bg-red-100/70 p-3 rounded-xl border border-red-300">
                Jendela Input (Deadline): <span class="font-bold"><?= esc($deadlineText) ?></span>
                <br>Data harus diisi dalam periode ini.
            </p>
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="p-4 mt-4 text-base font-medium text-green-800 bg-green-100 rounded-xl border border-green-300" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="p-4 mt-4 text-base font-medium text-red-800 bg-red-100 rounded-xl border border-red-300" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- FORM INPUT -->
        <form method="post" action="<?= base_url('student/daily-input/submit') ?>" class="<?= $isInputAllowed ? '' : 'opacity-50 pointer-events-none' ?>">
            <input type="hidden" name="activity_date" value="<?= esc($activityDate) ?>">

            <div class="overflow-x-auto shadow-2xl rounded-xl">
                <table class="w-full text-base text-left text-gray-700">
                    <thead class="text-sm font-semibold uppercase bg-indigo-600">
                        <!-- Perubahan: Memastikan teks header tetap kontras (putih) karena latar belakangnya biru tua -->
                        <tr class="text-white">
                            <!-- Kolom Kegiatan Karakter sekarang menggunakan width relatif (w-full) untuk rata kiri -->
                            <th scope="col" class="px-6 py-4 w-full">Kegiatan Karakter</th>
                            <!-- Nilai Max dan Skor Input menggunakan width tetap (w-28, w-40) untuk rata kanan/tengah -->
                            <th scope="col" class="px-6 py-4 w-28 text-center">Nilai Max</th>
                            <th scope="col" class="px-6 py-4 w-40 text-center">Skor Input (0 - Max)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $groupStyle = '';
                        $currentGroup = '';
                        $rowCounter = 0;
                        
                        // Icon mapping for groups
                        $groupIcons = [
                            'Rajin Sholat' => 'fas fa-mosque',
                            'Cinta Al Qur\'an' => 'fas fa-book-reader',
                            'Si Dermawan & Sayang Ortu' => 'fas fa-hand-holding-heart',
                            'Hebat dan Mandiri' => 'fas fa-running',
                        ];
                        ?>
                        <?php foreach ($activityMap as $code => $maxScore): 
                            $rowCounter++;
                            $activityName = ucwords(str_replace('_', ' ', $code));

                            // Logic untuk mengelompokkan baris berdasarkan kategori (Sholat, Qur'an, dll)
                            $newGroup = '';
                            if (strpos($code, 'sholat') !== false) {
                                $newGroup = 'Rajin Sholat';
                            } elseif (strpos($code, 'mengaji') !== false || strpos($code, 'murajaah') !== false) {
                                $newGroup = 'Cinta Al Qur\'an';
                            } elseif (strpos($code, 'ortu') !== false || strpos($code, 'shodaqah') !== false) {
                                $newGroup = 'Si Dermawan & Sayang Ortu';
                            } else {
                                $newGroup = 'Hebat dan Mandiri';
                            }
                            
                            if ($newGroup !== $currentGroup):
                                $currentGroup = $newGroup;
                                // Simple way to alternate group background color
                                $groupStyle = $rowCounter % 2 == 0 ? 'bg-indigo-100/50' : 'bg-indigo-100/70';
                        ?>
                        <tr class="<?= $groupStyle ?> border-b border-indigo-200">
                            <td colspan="3" class="px-6 py-3 font-extrabold text-lg text-indigo-800 tracking-wider">
                                <!-- Icon group disesuaikan ukurannya menjadi text-xl -->
                                <i class="<?= $groupIcons[$currentGroup] ?? 'fas fa-tags' ?> mr-2 text-xl"></i> <?= $currentGroup ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        
                        <tr class="bg-white border-b hover:bg-gray-50 transition duration-150">
                            <!-- Kolom Kegiatan: Menggunakan padding yang lebih besar untuk rata kiri optimal -->
                            <td class="px-6 py-4 font-medium text-gray-900 ml-4 pl-10 relative before:content-['•'] before:absolute before:left-6 before:top-1/2 before:-translate-y-1/2 before:text-indigo-500">
                                <?= $activityName ?>
                            </td>
                            <!-- Kolom Nilai Max: Rata tengah -->
                            <td class="px-6 py-4 text-center text-indigo-600 font-extrabold"><?= $maxScore ?></td>
                            <!-- Kolom Skor Input: Rata tengah -->
                            <td class="px-6 py-4 text-center">
                                <?php 
                                    // Ambil skor yang sudah ada atau default ke 0
                                    $currentScore = isset($existingScores[$code]) ? $existingScores[$code] : 0;
                                ?>
                                <input 
                                    type="number" 
                                    name="<?= $code ?>" 
                                    value="<?= $currentScore ?>"
                                    min="0"
                                    max="<?= $maxScore ?>"
                                    class="w-full max-w-[100px] p-2 border-2 border-gray-300 rounded-lg text-center font-bold text-lg text-indigo-800 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 transition duration-200 shadow-sm"
                                    <?= $isInputAllowed ? '' : 'disabled' ?>
                                >
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Tombol SIMPAN -->
            <div class="mt-10 flex justify-end">
                <?php if ($isInputAllowed): ?>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-xl shadow-xl transition duration-300 ease-in-out transform hover:scale-[1.02] focus:ring-4 focus:ring-indigo-300 flex items-center text-lg">
                        <i class="fas fa-save mr-2 text-xl"></i> SIMPAN & KIRIM DATA
                    </button>
                <?php else: ?>
                    <!-- Tombol Disabled: menggunakan warna abu-abu, teks putih (tetap kontras) -->
                    <button type="button" disabled class="bg-gray-400 text-white font-medium py-3 px-10 rounded-xl cursor-not-allowed shadow-md flex items-center text-lg">
                        <i class="fas fa-lock mr-2 text-xl"></i> JENDELA INPUT DITUTUP
                    </button>
                <?php endif; ?>
            </div>
        </form>
        
        <!-- Catatan Tambahan -->
        <div class="mt-12 pt-6 border-t border-gray-200 text-sm text-gray-500 text-center">
            <!-- Icon disesuaikan ukurannya menjadi text-base -->
            <p><i class="fas fa-info-circle mr-1 text-base"></i> Sistem ini mendukung pengisian data berdasarkan periode waktu yang ditentukan. Pastikan data yang Anda masukkan akurat.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
