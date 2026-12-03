<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO: satu pesan, satu aksi (cari acara) -->
<section class="tk-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="tk-eyebrow"><i class="bi bi-lightning-charge-fill"></i> Tiket digital · Cepat · Aman</span>
                <h1 class="tk-h1">Temukan acara.<br><span>Pesan tiket</span> dalam hitungan menit.</h1>
                <p class="tk-lead">Seminar, konser, festival, hingga workshop. Tiket langsung terbit sebagai e-ticket QR setelah pembayaran terverifikasi.</p>

                <form action="<?= site_url('events') ?>" method="get" class="tk-search" role="search">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" placeholder="Cari acara atau lokasi…" aria-label="Cari acara">
                    <button class="btn btn-accent" type="submit">Cari</button>
                </form>
            </div>

            <!-- Dekoratif: contoh e-ticket -->
            <div class="col-lg-5 d-none d-lg-block" aria-hidden="true">
                <div class="tk-ticket">
                    <div class="tk-ticket-top">
                        <span class="tk-valid"><i class="bi bi-check-circle-fill"></i> Valid</span>
                        <h4>Surabaya Tech Summit</h4>
                        <p><i class="bi bi-calendar-event"></i> Sabtu, 09.00 WIB<br>
                           <i class="bi bi-geo-alt"></i> Surabaya</p>
                    </div>
                    <div class="tk-ticket-bottom">
                        <i class="bi bi-qr-code"></i>
                        <small>VIP · 1 Peserta</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI -->
<section class="tk-section">
    <div class="container">
        <div class="tk-head"><h2>Jelajahi berdasarkan kategori</h2></div>
        <div class="row g-3 row-cols-2 row-cols-md-5">
            <?php foreach ($categories as $c): ?>
                <div class="col">
                    <a class="tk-cat" href="<?= site_url('events?category=' . $c['id']) ?>">
                        <span class="tk-cat-ic"><i class="bi <?= esc($c['icon']) ?>"></i></span>
                        <span><?= esc($c['category_name']) ?></span>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- EVENT: tab Populer / Terbaru -->
<section class="tk-section tk-section-alt">
    <div class="container">
        <div class="tk-head d-flex flex-wrap justify-content-between align-items-end gap-3">
            <h2 class="mb-0">Acara untuk Anda</h2>
            <ul class="nav tk-pills" role="tablist">
                <li><button class="active" data-bs-toggle="pill" data-bs-target="#tab-popular" type="button">Terpopuler</button></li>
                <li><button data-bs-toggle="pill" data-bs-target="#tab-latest" type="button">Terbaru</button></li>
            </ul>
        </div>

        <div class="tab-content">
            <?php foreach (['popular' => $popular, 'latest' => $latest] as $key => $list): ?>
                <div class="tab-pane fade <?= $key === 'popular' ? 'show active' : '' ?>" id="tab-<?= $key ?>">
                    <?php if (! $list): ?>
                        <p class="tk-muted">Belum ada acara yang dipublikasikan.</p>
                    <?php else: ?>
                        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3">
                            <?php foreach ($list as $e): ?>
                                <div class="col"><?= view('partials/EventCard', ['e' => $e]) ?></div>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?= site_url('events') ?>" class="btn btn-outline-primary-tk px-4">Lihat semua acara <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- CARA KERJA: tepat 3 langkah -->
<section class="tk-section">
    <div class="container">
        <div class="tk-head text-center"><h2>Tiga langkah, tiket di tangan</h2></div>
        <div class="row g-4">
            <?php
            $steps = [
                ['bi-search',        'Pilih acara',   'Cari acara dan kategori tiket yang sesuai.'],
                ['bi-wallet2',       'Bayar',         'Selesaikan pembayaran sebelum batas waktu.'],
                ['bi-qr-code-scan',  'Scan &amp; masuk', 'Tunjukkan QR e-ticket Anda di pintu masuk.'],
            ];
            foreach ($steps as $i => [$icon, $ttl, $desc]): ?>
                <div class="col-md-4">
                    <div class="tk-step">
                        <span class="tk-step-no"><?= $i + 1 ?></span>
                        <i class="bi <?= $icon ?>"></i>
                        <h3><?= $ttl ?></h3>
                        <p><?= $desc ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>