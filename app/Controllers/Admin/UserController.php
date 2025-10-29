<?php foreach ($upcoming_events as $event): ?>
<div class="carousel-item <?= $event['is_active'] ? 'active' : '' ?>">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= base_url('uploads/events/' . $event['image']) ?>" class="card-img-top" alt="<?= esc($event['title']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= esc($event['title']) ?></h5>
                    <p class="card-text"><small class="text-muted"><?= esc($event['event_date']) ?></small></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>