// main.js

// Memastikan semua skrip dijalankan setelah dokumen siap
document.addEventListener('DOMContentLoaded', function() {
    
    // ----------------------------------------------------
    // 1. Inisialisasi Carousel/Slider (Upcoming Events)
    // Cek jumlah item carousel untuk inisialisasi manual
    var eventCarousel = document.getElementById('eventCarousel');
    
    if (eventCarousel) {
        var carouselItems = eventCarousel.querySelectorAll('.carousel-item');
        
        // HANYA inisialisasi Bootstrap Carousel JIKA ADA LEBIH DARI 1 item (atau 1 slide)
        if (carouselItems.length > 1 || (carouselItems.length == 1 && eventCarousel.dataset.slide === 'multi')) {
            var carousel = new bootstrap.Carousel(eventCarousel, {
                interval: 5000, // Geser setiap 5 detik
                pause: 'hover'  // Jeda saat mouse di atas slider
            });
            console.log("Carousel 'Upcoming Events' terinisialisasi.");
        } else {
            // Jika hanya 1 item, hilangkan kontrol dan pastikan tidak auto-slide
            eventCarousel.classList.remove('slide');
            console.log("Carousel tidak diinisialisasi (hanya 1 item atau tidak ada).");
            
            // Sembunyikan kontrol jika ada
            const controls = eventCarousel.querySelectorAll('.carousel-control-prev, .carousel-control-next');
            controls.forEach(control => control.style.display = 'none');
        }
    }

    // ----------------------------------------------------
    // 2. Interaksi Video Modal (Tetap sama)
    var videoModal = document.getElementById('videoModal');
    if (videoModal) {
        videoModal.addEventListener('hidden.bs.modal', function (event) {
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
    // 3. Efek Sederhana pada Feature Cards (Tetap sama)
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('click', () => {
            console.log("Card clicked!");
            // window.location.href = card.dataset.url;
        });
    });

});