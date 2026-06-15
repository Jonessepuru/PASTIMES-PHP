<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Home';
$products = get_products();
$featured = array_slice($products, 0, 6);
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <p class="eyebrow">Est. 2026 &middot; Cape Town</p>
            <h1>Where yesterday<br><em>finds tomorrow.</em></h1>
            <p class="lede">A curated marketplace for vintage clothing with character &mdash; pieces that have lived a little, ready for their next chapter.</p>
            <div class="hero-actions">
                <a href="<?= url('shop.php') ?>" class="btn-primary btn-lg">Shop the collection</a>
                <a href="<?= url('sell.php') ?>" class="btn-ghost btn-lg">Sell with us</a>
            </div>

            <div class="hero-stats">
                <div><strong>500+</strong><span>Curated pieces</span></div>
                <div><strong>1970s &mdash; 2000s</strong><span>Eras represented</span></div>
                <div><strong>100%</strong><span>Authenticated</span></div>
            </div>
        </div>

        <div class="hero-art">
            <div class="hero-card hero-card-1">
                <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&q=80" alt="Velvet blazer">
            </div>
            <div class="hero-card hero-card-2">
                <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=500&q=80" alt="Tea dress">
            </div>
            <div class="hero-card hero-card-3">
                <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500&q=80" alt="Bomber jacket">
            </div>
        </div>
    </div>
</section>

<section class="strip">
    <div class="container strip-inner">
        <span>Authenticated</span>
        <span>&middot;</span>
        <span>South African owned</span>
        <span>&middot;</span>
        <span>Free shipping over R750</span>
        <span>&middot;</span>
        <span>7-day returns</span>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow">This week's drop</p>
                <h2>Recently unearthed.</h2>
            </div>
            <a href="<?= url('shop.php') ?>" class="link-arrow">See everything &rarr;</a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured as $p): ?>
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
                            <form method="post" action="<?= url('cart.php') ?>" class="inline-form">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                                <button type="submit" class="btn-small">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container two-col">
        <div>
            <p class="eyebrow">Our philosophy</p>
            <h2>Clothes with a past tense.</h2>
            <p>We believe great clothing has memory. Every Pastimes piece is hand-picked from estate sales, family closets, and trusted vintage dealers across South Africa. We check seams, repair what we can, and never list anything we wouldn't wear ourselves.</p>
            <p>The result is a small, considered marketplace where every garment has been seen by human eyes before it lands in yours.</p>
            <a href="<?= url('about.php') ?>" class="link-arrow">Read our story &rarr;</a>
        </div>
        <div class="philosophy-art">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&q=80" alt="Vintage rail">
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
