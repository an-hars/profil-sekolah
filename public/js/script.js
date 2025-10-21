// Memastikan semua skrip dijalankan setelah dokumen siap
document.addEventListener('DOMContentLoaded', function() {
    
    // ----------------------------------------------------
    // 1. Inisialisasi Carousel/Slider (Upcoming Events)
    // Walaupun Bootstrap 5 biasanya menginisialisasi carousel secara otomatis
    // menggunakan data attributes, inisialisasi manual disarankan untuk kontrol.
    var eventCarousel = document.getElementById('eventCarousel');
    if (eventCarousel) {
        // Opsi: Jika Anda ingin mengatur interval slide atau opsi lainnya
        var carousel = new bootstrap.Carousel(eventCarousel, {
            interval: 5000, // Geser setiap 5 detik
            pause: 'hover'   // Jeda saat mouse di atas slider
        });
        console.log("Carousel 'Upcoming Events' terinisialisasi.");
    }

    // ----------------------------------------------------
    // 2. Interaksi Video Modal
    // Saat modal video tertutup, hentikan pemutaran video (jika ada)
    var videoModal = document.getElementById('videoModal');
    if (videoModal) {
        videoModal.addEventListener('hidden.bs.modal', function (event) {
            // Dapatkan iframe di dalam modal
            var iframe = videoModal.querySelector('iframe');
            if (iframe) {
                // Hentikan video dengan mereset sumber iframe
                var iframeSrc = iframe.src;
                iframe.src = iframeSrc; 
            }
        });
        console.log("Interaksi Video Modal siap.");
    }
    
    // ----------------------------------------------------
    // 3. Efek Sederhana pada Feature Cards
    // (Tambahan: Anda sudah memiliki animasi hover di CSS, ini hanya contoh JS)
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('click', () => {
            console.log("Card clicked!");
            // Anda bisa menambahkan logika pengalihan halaman di sini
            // window.location.href = card.dataset.url;
        });
    });

});