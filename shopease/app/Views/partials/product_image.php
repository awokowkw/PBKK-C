<?php
$categoryName = strtolower((string) ($product['category_name'] ?? ''));
$categoryClass = '';
$categoryIcon = 'bi-box-seam';

if (str_contains($categoryName, 'elektronik')) {
    $categoryClass = 'se-placeholder--elektronik';
    $categoryIcon = 'bi-headphones';
} elseif (str_contains($categoryName, 'fashion')) {
    $categoryClass = 'se-placeholder--fashion';
    $categoryIcon = 'bi-bag-heart';
} elseif (str_contains($categoryName, 'aksesoris')) {
    $categoryClass = 'se-placeholder--aksesoris';
    $categoryIcon = 'bi-smartwatch';
}

$imgClass = $imgClass ?? '';
?>
<?php if (!empty($product['image'])): ?>
    <img src="<?= base_url('uploads/products/' . esc($product['image'])) ?>"
         class="<?= esc($imgClass) ?>"
         alt="<?= esc($product['name']) ?>">
<?php else: ?>
    <div class="se-placeholder <?= $categoryClass ?>" role="img" aria-label="<?= esc($product['name']) ?>">
        <i class="bi <?= $categoryIcon ?> se-placeholder-icon" aria-hidden="true"></i>
        <span class="se-placeholder-label"><?= esc($product['category_name'] ?? 'Produk') ?></span>
    </div>
<?php endif; ?>
