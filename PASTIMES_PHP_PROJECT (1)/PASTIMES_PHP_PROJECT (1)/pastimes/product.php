<?php
require_once __DIR__ . '/includes/functions.php';

$id = $_GET['id'] ?? '';
$product = get_product($id);

if (!$product) {
    flash('error', 'That listing could not be found.');
    header('Location: ' . url('shop.php'));
    exit;
}

$page_title = $product['title'];
$similar = array_filter(get_products(), function ($p) use ($product) {
    return $p['category'] === $product['category'] && $p['id'] !== $product['id'];
});
$similar = array_slice($similar, 0, 3);

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container product-detail">
        <a href="<?= url('shop.php') ?>" class="back-link">&larr; Back to shop</a>

        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?= e($product['image']) ?>" alt="<?= e($product['title']) ?>">
            </div>

            <div class="product-detail-info">
                <p class="eyebrow"><?= e($product['era']) ?> &middot; <?= e($product['category']) ?></p>
                <h1><?= e($product['title']) ?></h1>

                <div class="product-detail-price"><?= format_price($product['price']) ?></div>

                <ul class="product-specs">
                    <li><span>Size</span><strong><?= e($product['size']) ?></strong></li>
                    <li><span>Era</span><strong><?= e($product['era']) ?></strong></li>
                    <li><span>Condition</span><strong><?= e($product['condition']) ?></strong></li>
                    <li><span>Seller</span><strong><?= e($product['seller']) ?></strong></li>
                </ul>

                <p class="product-description"><?= nl2br(e($product['description'])) ?></p>

                <form method="post" action="<?= url('cart.php') ?>" class="product-buy">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                    <input type="hidden" name="redirect" value="cart">
                    <button type="submit" class="btn-primary btn-lg btn-block">Add to cart &middot; <?= format_price($product['price']) ?></button>
                </form>

                <div class="trust-row">
                    <div><strong>Authenticated</strong><span>Hand-checked by our team</span></div>
                    <div><strong>7-day returns</strong><span>If it's not right, send it back</span></div>
                </div>
            </div>
        </div>

        <?php if (!empty($similar)): ?>
            <div class="section-head" style="margin-top: 4rem">
                <h2>You might also like</h2>
            </div>
            <div class="product-grid">
                <?php foreach ($similar as $p): ?>
                    <article class="product-card">
                        <a href="<?= url('product.php?id=' . urlencode($p['id'])) ?>" class="product-image">
                            <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                            <span class="product-era"><?= e($p['era']) ?></span>
                        </a>
                        <div class="product-body">
                            <h3><a href="<?= url('product.php?id=' . urlencode($p['id'])) ?>"><?= e($p['title']) ?></a></h3>
                            <p class="product-meta"><?= e($p['category']) ?> &middot; Size <?= e($p['size']) ?></p>
                            <div class="product-foot">
                                <span class="product-price"><?= format_price($p['price']) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
