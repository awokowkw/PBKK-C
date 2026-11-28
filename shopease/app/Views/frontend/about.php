<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
    </ol>
</nav>

<!-- Cerita Singkat -->
<section class="se-card p-4 p-md-5 mb-4">
    <div class="row align-items-center gy-4">
        <div class="col-lg-8">
            <span class="se-badge-category mb-2">Tentang ShopEase</span>
            <h1 class="h2 fw-bold mb-3">Belanja Online Mudah, Bersih, dan Terpercaya</h1>
            <p class="text-muted mb-3">
                ShopEase lahir dari keinginan untuk menghadirkan pengalaman menjelajah katalog produk secara ringkas tanpa tampilan yang membingungkan. Kami percaya pencarian produk yang cepat, informasi harga yang transparan, dan navigasi yang rapi adalah fondasi utama kepercayaan pelanggan.
            </p>
            <p class="text-muted mb-0">
                Dikembangkan menggunakan arsitektur modern CodeIgniter 4, ShopEase terus disempurnakan agar nyaman diakses melalui perangkat desktop maupun ponsel.
            </p>
        </div>
        <div class="col-lg-4 text-center">
            <div class="p-4 rounded-4" style="background: var(--se-primary-soft);">
                <i class="bi bi-shop-window text-primary" style="font-size: 4rem;" aria-hidden="true"></i>
                <p class="fw-bold text-primary mt-2 mb-0">ShopEase Marketplace</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Fiktif Sederhana -->
<section class="mb-4" aria-label="Statistik ShopEase">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="se-card p-4 text-center h-100">
                <div class="h2 fw-bold text-primary mb-1">1.200+</div>
                <div class="small text-muted">Pengguna Terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="se-card p-4 text-center h-100">
                <div class="h2 fw-bold text-warning mb-1">500+</div>
                <div class="small text-muted">Produk Terkurasi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="se-card p-4 text-center h-100">
                <div class="h2 fw-bold text-success mb-1">99%</div>
                <div class="small text-muted">Kepuasan Pengunjung</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="se-card p-4 text-center h-100">
                <div class="h2 fw-bold text-info mb-1">24/7</div>
                <div class="small text-muted">Akses Katalog Online</div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai-Nilai Kami -->
<section aria-labelledby="heading-values">
    <h2 id="heading-values" class="h4 fw-bold mb-3">Nilai-Nilai Kami</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-eye text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Transparansi</h3>
                <p class="small text-muted mb-0">Setiap produk menampilkan detail, kategori, harga, dan status stok secara jelas tanpa informasi tersembunyi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-universal-access text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Kemudahan Akses</h3>
                <p class="small text-muted mb-0">Dirancang dengan prinsip aksesibilitas agar nyaman digunakan oleh semua orang di berbagai ukuran layar.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-shield-lock text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Keamanan Data</h3>
                <p class="small text-muted mb-0">Menjaga keamanan akun dan validasi data di setiap interaksi pengguna pada sistem.</p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
