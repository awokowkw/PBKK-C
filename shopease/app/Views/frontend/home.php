<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- 1. Hero Section -->
<section class="se-hero p-4 p-md-5 mb-5">
    <div class="row align-items-center gy-4 position-relative" style="z-index: 1;">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                <i class="bi bi-stars me-1" aria-hidden="true"></i>Marketplace Pilihan Anda
            </span>
            <h1 class="display-5 fw-bold mb-3">Belanja Produk Berkualitas, Praktis &amp; Terpercaya</h1>
            <p class="lead opacity-90 mb-4">
                Temukan koleksi elektronik, fashion, dan aksesoris pilihan dengan informasi harga transparan dan navigasi yang nyaman.
            </p>

            <!-- Hero Search -->
            <form action="/catalog" method="get" class="se-hero-search mb-4" role="search" aria-label="Cari produk di katalog" data-no-loading>
                <div class="input-group input-group-lg shadow-sm">
                    <label for="heroSearchInput" class="visually-hidden">Cari produk</label>
                    <input id="heroSearchInput" type="search" name="q" class="form-control"
                           placeholder="Cari headphone, sneakers, jam tangan...">
                    <button type="submit" class="btn btn-accent px-4 btn-touch">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>Cari
                    </button>
                </div>
            </form>

            <div class="d-flex flex-wrap gap-3">
                <a href="/catalog" class="btn btn-light btn-lg text-primary fw-bold btn-touch px-4">
                    <i class="bi bi-grid me-2" aria-hidden="true"></i>Lihat Katalog
                </a>
                <?php if (!session()->get('logged_in')): ?>
                    <a href="/register" class="btn btn-outline-light btn-lg btn-touch px-4">
                        <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Daftar Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Custom SVG/CSS Visual Composition -->
        <div class="col-lg-5 d-none d-lg-flex justify-content-center">
            <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 text-center" style="max-width: 340px;">
                <svg viewBox="0 0 260 220" width="260" height="220" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi belanja online ShopEase">
                    <rect x="20" y="25" width="220" height="170" rx="20" fill="rgba(255,255,255,0.14)" stroke="rgba(255,255,255,0.35)" stroke-width="2"/>
                    <rect x="42" y="50" width="84" height="84" rx="14" fill="#F59E0B"/>
                    <path d="M70 92L82 104L102 80" stroke="#1E293B" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="142" y="54" width="76" height="14" rx="7" fill="rgba(255,255,255,0.85)"/>
                    <rect x="142" y="78" width="56" height="10" rx="5" fill="rgba(255,255,255,0.5)"/>
                    <rect x="142" y="102" width="68" height="28" rx="10" fill="#ffffff"/>
                    <rect x="42" y="152" width="176" height="20" rx="10" fill="rgba(255,255,255,0.22)"/>
                    <circle cx="215" cy="40" r="14" fill="#10B981"/>
                    <path d="M209 40L213 44L221 36" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="small text-white-50 mt-2">Katalog terstruktur &amp; mudah dijelajahi</div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Kategori Produk -->
<section class="mb-5" aria-labelledby="heading-categories">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 id="heading-categories" class="h4 fw-bold mb-1">Kategori Pilihan</h2>
            <p class="text-muted small mb-0">Telusuri produk sesuai kebutuhan Anda</p>
        </div>
        <a href="/catalog" class="btn btn-outline-primary btn-sm">Semua Produk <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
    </div>

    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <?php
            $catLower = strtolower($cat['name']);
            $icon = 'bi-tag';
            if (str_contains($catLower, 'elektronik')) $icon = 'bi-headphones';
            elseif (str_contains($catLower, 'fashion')) $icon = 'bi-bag-heart';
            elseif (str_contains($catLower, 'aksesoris')) $icon = 'bi-smartwatch';
            ?>
            <div class="col-6 col-md-4">
                <a href="/catalog?category=<?= $cat['id'] ?>" class="text-decoration-none">
                    <div class="se-card se-card-hover p-3 p-md-4 d-flex align-items-center gap-3 h-100">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 52px; height: 52px; background-color: var(--se-primary-soft); color: var(--se-primary);">
                            <i class="bi <?= $icon ?> fs-4" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1"><?= esc($cat['name']) ?></h3>
                            <span class="small text-muted"><?= (int) ($cat['product_count'] ?? 0) ?> produk aktif</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. Produk Terbaru -->
<section class="mb-5" aria-labelledby="heading-latest">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 id="heading-latest" class="h4 fw-bold mb-1">Produk Terbaru</h2>
            <p class="text-muted small mb-0">Koleksi terbaru yang tersedia saat ini</p>
        </div>
        <a href="/catalog" class="btn btn-outline-primary btn-sm">Lihat Semua <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
    </div>

    <?php if (empty($latestProducts)): ?>
        <div class="se-card p-5 text-center">
            <i class="bi bi-box-seam fs-1 text-muted mb-2 d-block" aria-hidden="true"></i>
            <p class="text-muted mb-0">Belum ada produk yang tersedia saat ini.</p>
        </div>
    <?php else: ?>
        <div class="row g-3 g-md-4">
            <?php foreach ($latestProducts as $p): ?>
                <div class="col-6 col-md-3">
                    <?= view('partials/product_card', ['p' => $p]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- 4. Blok Keunggulan -->
<section class="mb-5" aria-labelledby="heading-benefits">
    <h2 id="heading-benefits" class="h4 fw-bold mb-3">Mengapa Memilih ShopEase?</h2>
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="se-card p-4 h-100">
                <div class="text-primary fs-3 mb-2"><i class="bi bi-award" aria-hidden="true"></i></div>
                <h3 class="h6 fw-bold">Produk Pilihan</h3>
                <p class="small text-muted mb-0">Setiap produk dikelompokkan rapi berdasarkan kategori yang jelas.</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="se-card p-4 h-100">
                <div class="text-warning fs-3 mb-2"><i class="bi bi-cash-coin" aria-hidden="true"></i></div>
                <h3 class="h6 fw-bold">Harga Jelas</h3>
                <p class="small text-muted mb-0">Informasi harga dan ketersediaan stok ditampilkan secara transparan.</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="se-card p-4 h-100">
                <div class="text-success fs-3 mb-2"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                <h3 class="h6 fw-bold">Akun Aman</h3>
                <p class="small text-muted mb-0">Autentikasi terenkripsi dan perlindungan sesi untuk keamanan akun Anda.</p>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="se-card p-4 h-100">
                <div class="text-info fs-3 mb-2"><i class="bi bi-layout-text-window-reverse" aria-hidden="true"></i></div>
                <h3 class="h6 fw-bold">Tampilan Nyaman</h3>
                <p class="small text-muted mb-0">Antarmuka responsif dan mudah diakses baik di desktop maupun ponsel.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Banner Ajakan Mendaftar (hanya untuk pengunjung belum login) -->
<?php if (!session()->get('logged_in')): ?>
    <section class="se-card p-4 p-md-5 bg-white border-primary border-opacity-25" aria-labelledby="heading-cta">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <h2 id="heading-cta" class="h4 fw-bold mb-1">Siap Mulai Menjelajahi ShopEase?</h2>
                <p class="text-muted mb-0">Buat akun gratis sekarang untuk pengalaman berbelanja yang lebih personal.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/register" class="btn btn-primary btn-lg btn-touch px-4">
                    Daftar Gratis <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?= $this->endSection() ?>
