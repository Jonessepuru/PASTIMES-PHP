<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Shop';

$all = get_products();
$category = $_GET['category'] ?? '';
$era = $_GET['era'] ?? '';
$sort = $_GET['sort'] ?? '';
$q = trim($_GET['q'] ?? '');

$products = array_filter($all, function ($p) use ($category, $era, $q) {
    if ($category && $p['category'] !== $category) return false;
    if ($era && $p['era'] !== $era) return false;
    if ($q) {
        $hay = strtolower($p['title'] . ' ' . $p['description'] . ' ' . $p['category']);
        if (strpos($hay, strtolower($q)) === false) return false;
    }
    return true;
});

if ($sort === 'price_asc') {
    usort($products, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sort === 'price_desc') {
    usort($products, fn($a, $b) => $b['price'] <=> $a['price']);
}

$categories = array_values(array_unique(array_column($all, 'category')));
$eras = array_values(array_unique(array_column($all, 'era')));
sort($eras);

include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">Browse</p>
        <h1>The Shop</h1>
        <p class="lede">Every piece curated, photographed and described by hand. Nothing here is mass-produced.</p>
    </div>
</section>

<section class="section">
    <div class="container shop-layout">
        <aside class="filters">
            <form method="get" action="<?= url('shop.php') ?>" class="filter-form">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" name="q" value="<?= e($q) ?>" placeholder="What are you looking for?">
                </div>

                <div class="filter-group">
                    <label>Category</label>
                    <select name="category">
                        <option value="">All categories</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Era</label>
                    <select name="era">
                        <option value="">All eras</option>
                        <?php foreach ($eras as $en): ?>
                            <option value="<?= e($en) ?>" <?= $era === $en ? 'selected' : '' ?>><?= e($en) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Sort</label>
                    <select name="sort">
                        <option value="">Newest first</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price &mdash; low to high</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price &mdash; high to low</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary btn-block">Apply filters</button>
                <a href="<?= url('shop.php') ?>" class="link-arrow filter-clear">Clear all</a>
            </form>
        </aside>

        <div>
            <div class="shop-count"><?= count($products) ?> piece<?= count($products) === 1 ? '' : 's' ?> found</div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <h3>Nothing here&mdash;yet.</h3>
                    <p>Try widening your filters, or <a href="<?= url('shop.php') ?>">browse everything</a>.</p>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $p): ?>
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
                                        <button type="submit" class="btn-small">Add</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
