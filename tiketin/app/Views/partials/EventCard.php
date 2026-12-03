<?php
$available = (int) $e['available'];
$coverIdx  = $e['category_id'] % 5;
?>
<a href="<?= site_url('events/' . $e['slug']) ?>" class="tk-card h-100 text-decoration-none">
    <div class="tk-cover cover-<?= $coverIdx ?>">
        <?php if (! empty($e['poster'])): ?>
            <img src="<?= base_url('uploads/posters/' . $e['poster']) ?>" alt="<?= esc($e['event_name']) ?>">
        <?php else: ?>
            <i class="bi <?= esc($e['icon'] ?? 'bi-ticket-perforated') ?>"></i>
        <?php endif ?>

        <span class="tk-date">
            <b><?= tgl_indo($e['event_date'], 'd') ?></b>
            <small><?= tgl_indo($e['event_date'], 'MMM') ?></small>
        </span>

        <?php if ($available <= 0): ?>
            <span class="tk-badge tk-badge-soldout">Habis</span>
        <?php elseif ($available <= 20): ?>
            <span class="tk-badge tk-badge-low">Tersisa <?= $available ?></span>
        <?php endif ?>
    </div>

    <div class="p-3 pb-2">
        <small class="tk-muted"><?= esc($e['category_name']) ?></small>
        <h3 class="tk-card-title"><?= esc($e['event_name']) ?></h3>
        <p class="tk-muted small mb-0"><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></p>
    </div>

    <div class="tk-card-foot">
        <?php if ($e['min_price'] === null): ?>
            <span class="tk-muted">Segera hadir</span>
        <?php else: ?>
            <span><small class="tk-muted d-block">Mulai dari</small>
                <b><?= (float) $e['min_price'] === 0.0 ? 'Gratis' : rupiah($e['min_price']) ?></b></span>
            <i class="bi bi-arrow-right-circle-fill tk-go"></i>
        <?php endif ?>
    </div>
</a>