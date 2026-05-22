<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$page_title = 'My account';

$orders = array_values(array_filter(load_json(ORDERS_FILE), function ($o) use ($user) {
    return $o['user'] === $user['email'];
}));

include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">Welcome back</p>
        <h1>Hello, <?= e(explode(' ', $user['name'])[0]) ?>.</h1>
        <p class="lede">This is your home base &mdash; orders, listings, and account details all live here.</p>
    </div>
</section>

<section class="section">
    <div class="container dashboard-grid">
        <aside class="dashboard-card">
            <h3>Account</h3>
            <p><strong>Name:</strong> <?= e($user['name']) ?></p>
            <p><strong>Email:</strong> <?= e($user['email']) ?></p>
            <p><strong>Role:</strong> <?= e(ucfirst($user['role'])) ?></p>
            <p><strong>Member since:</strong> <?= e($user['joined'] ?? date('Y-m-d')) ?></p>
        </aside>

        <div class="dashboard-card dashboard-main">
            <div class="section-head">
                <h2>Recent orders</h2>
                <a href="<?= url('shop.php') ?>" class="link-arrow">Keep shopping &rarr;</a>
            </div>

            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <p>No orders yet. Treat yourself.</p>
                    <a href="<?= url('shop.php') ?>" class="btn-primary">Browse the shop</a>
                </div>
            <?php else: ?>
                <ul class="order-list">
                    <?php foreach (array_reverse($orders) as $o): ?>
                        <li>
                            <div>
                                <strong><?= e($o['id']) ?></strong>
                                <span><?= e($o['date']) ?></span>
                            </div>
                            <div>
                                <span class="badge"><?= e($o['status']) ?></span>
                                <strong><?= format_price($o['total']) ?></strong>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($user['role'] === 'seller'): ?>
                <div class="section-head" style="margin-top: 3rem">
                    <h2>Seller tools</h2>
                </div>
                <div class="quick-actions">
                    <a href="<?= url('sell.php') ?>" class="btn-primary">List a new piece</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
