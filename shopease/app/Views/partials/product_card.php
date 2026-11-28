<article class="se-card se-card-hover h-100 d-flex flex-column">
    <div class="se-product-media">
        <?= view('partials/product_image', ['product' => $p]) ?>
        <?php if ((int) $p['stock'] === 0): ?>
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Habis</span>
        <?php elseif ((int) $p['stock'] <= 10): ?>
            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Stok Menipis</span>
        <?php endif; ?>
    </div>
    <div class="card-body p-3 d-flex flex-column flex-grow-1">
        <div class="mb-2">
            <span class="se-badge-category"><?= esc($p['category_name']) ?></span>
        </div>
        <h3 class="h6 fw-bold mb-2 text-truncate" title="<?= esc($p['name']) ?>">
            <?= esc($p['name']) ?>
        </h3>
        <p class="se-price mb-3">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
        <a href="/product/<?= $p['id'] ?>" class="btn btn-primary btn-sm btn-touch mt-auto w-100">
            <i class="bi bi-eye me-1" aria-hidden="true"></i> Detail Produk
        </a>
    </div>
</article>
