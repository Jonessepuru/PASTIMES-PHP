<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' | ' : '' ?><?= SITE_NAME ?> &mdash; <?= SITE_TAGLINE ?></title>
    <meta name="description" content="Pastimes is South Africa's marketplace for curated vintage clothing &mdash; buy and sell pre-loved fashion with character.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="<?= url('index.php') ?>" class="brand">
            <span class="brand-mark">P</span>
            <span class="brand-text">Pastimes</span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="site-nav" id="siteNav">
            <a class="<?= active_page('index.php') ?>" href="<?= url('index.php') ?>">Home</a>
            <a class="<?= active_page('shop.php') ?>" href="<?= url('shop.php') ?>">Shop</a>
            <a class="<?= active_page('sell.php') ?>" href="<?= url('sell.php') ?>">Sell</a>
            <a class="<?= active_page('about.php') ?>" href="<?= url('about.php') ?>">About</a>
            <a class="<?= active_page('contact.php') ?>" href="<?= url('contact.php') ?>">Contact</a>

            <a class="cart-link <?= active_page('cart.php') ?>" href="<?= url('cart.php') ?>">
                Cart
                <span class="cart-badge" id="cartBadge"><?= cart_count() ?></span>
            </a>

            <?php if (current_user()): ?>
                <a class="<?= active_page('dashboard.php') ?>" href="<?= url('dashboard.php') ?>">My Account</a>
                <a class="btn-ghost" href="<?= url('logout.php') ?>">Log out</a>
            <?php else: ?>
                <a class="<?= active_page('login.php') ?>" href="<?= url('login.php') ?>">Log in</a>
                <a class="btn-primary" href="<?= url('register.php') ?>">Join</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($msg = flash('success')): ?>
    <div class="flash flash-success container"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="flash flash-error container"><?= e($msg) ?></div>
<?php endif; ?>

<main class="site-main">
