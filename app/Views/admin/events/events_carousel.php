<div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <!-- Pastikan variabel $upcoming_events didefinisikan sebelum view ini dimuat -->
        <?php if (!empty($upcoming_events) && is_array($upcoming_events)): ?>
            <?php foreach ($upcoming_events as $event): ?>
                <div class="carousel-item <?= $event['is_active'] ? 'active' : '' ?>">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card h-100 shadow-lg border-0 rounded-lg overflow-hidden">
                                <!-- Menggunakan placeholder jika gambar tidak ditemukan atau error -->
                                <?php 
                                    $imageUrl = base_url('uploads/events/' . $event['image']);
                                    $placeholderUrl = 'https://placehold.co/800x400/007bff/ffffff?text=Event+Image'; 
                                ?>
                                <img 
                                    src="<?= $imageUrl ?>" 
                                    class="card-img-top object-cover" 
                                    alt="<?= esc($event['title']) ?>"
                                    style="height: 250px;"
                                    onerror="this.onerror=null;this.src='<?= $placeholderUrl ?>';"
                                >
                                <div class="card-body text-center bg-light">
                                    <h5 class="card-title fw-bold text-primary mb-2"><?= esc($event['title']) ?></h5>
                                    <p class="card-text text-dark">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <small class="text-muted"><?= esc($event['event_date']) ?></small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active">
                <div class="alert alert-info text-center" role="alert">
                    Tidak ada event mendatang yang ditemukan.
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Navigasi Carousel -->
    <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>