<?php
require_once __DIR__ . '/includes/functions.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? '';

    if ($action === 'add' && $id) {
        add_to_cart($id, max(1, (int)($_POST['qty'] ?? 1)));
        flash('success', 'Added to your cart.');
    } elseif ($action === 'remove' && $id) {
        remove_from_cart($id);
        flash('success', 'Removed from your cart.');
    } elseif ($action === 'clear') {
        clear_cart();
        flash('success', 'Cart cleared.');
    } elseif ($action === 'checkout') {
        if (!current_user()) {
            flash('error', 'Please log in to complete your purchase.');
            header('Location: ' . url('login.php?next=cart.php'));
            exit;
        }
        if (cart_count() === 0) {
            flash('error', 'Your cart is empty.');
            header('Location: ' . url('cart.php'));
            exit;
        }
        $orders = load_json(ORDERS_FILE);
        $orders[] = [
            'id' => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8)),
            'user' => current_user()['email'],
            'items' => get_cart(),
            'total' => cart_total(),
            'date' => date('Y-m-d H:i:s'),
            'status' => 'Confirmed (prototype)',
        ];
        save_json(ORDERS_FILE, $orders);
        clear_cart();
        flash('success', 'Order placed! (This is a prototype - no payment was charged.)');
        header('Location: ' . url('dashboard.php'));
        exit;
    }

    header('Location: ' . url('cart.php'));
    exit;
}

$page_title = 'Cart';
$cart = get_cart();
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">Your bag</p>
        <h1>Cart</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cart)): ?>
            <div class="empty-state">
                <h3>Your cart is empty.</h3>
                <p>Plenty of one-of-a-kind pieces waiting.</p>
                <a href="<?= url('shop.php') ?>" class="btn-primary">Browse the shop</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($cart as $item): ?>
                        <div class="cart-item">
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                            <div class="cart-item-body">
                                <h3><?= e($item['title']) ?></h3>
                                <p class="product-meta">Qty: <?= (int)$item['qty'] ?></p>
                                <p class="product-price"><?= format_price($item['price'] * $item['qty']) ?></p>
                                <form method="post" action="<?= url('cart.php') ?>" class="inline-form">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button type="submit" class="link-remove">Remove</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <aside class="cart-summary">
                    <h3>Order summary</h3>
                    <div class="cart-row"><span>Subtotal</span><strong><?= format_price(cart_total()) ?></strong></div>
                    <div class="cart-row"><span>Shipping</span><strong><?= cart_total() >= 750 ? 'Free' : format_price(85) ?></strong></div>
                    <hr>
                    <div class="cart-row cart-total"><span>Total</span><strong><?= format_price(cart_total() + (cart_total() >= 750 ? 0 : 85)) ?></strong></div>

                    <form method="post" action="<?= url('cart.php') ?>">
                        <input type="hidden" name="action" value="checkout">
                        <button type="submit" class="btn-primary btn-block btn-lg">Checkout</button>
                    </form>

                    <form method="post" action="<?= url('cart.php') ?>" class="inline-form">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn-ghost btn-block">Clear cart</button>
                    </form>

                    <p class="muted">This is a prototype &mdash; no real payment is processed.</p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
