<?php
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$data = [
    'title' => '', 'price' => '', 'category' => '', 'era' => '',
    'size' => '', 'condition' => '', 'description' => '', 'image' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!current_user()) {
        flash('error', 'Please log in to list an item.');
        header('Location: ' . url('login.php?next=sell.php'));
        exit;
    }

    foreach (array_keys($data) as $k) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if (strlen($data['title']) < 3) $errors[] = 'Title must be at least 3 characters.';
    if (!is_numeric($data['price']) || $data['price'] <= 0) $errors[] = 'Price must be a positive number.';
    if (!$data['category']) $errors[] = 'Please choose a category.';
    if (!$data['era']) $errors[] = 'Please choose an era.';
    if (!$data['size']) $errors[] = 'Please add a size.';
    if (!$data['condition']) $errors[] = 'Please choose the condition.';
    if (strlen($data['description']) < 20) $errors[] = 'Description must be at least 20 characters.';
    if (!filter_var($data['image'], FILTER_VALIDATE_URL)) $errors[] = 'Please paste a valid image URL.';

    if (empty($errors)) {
        $product = [
            'title' => $data['title'],
            'price' => (float)$data['price'],
            'category' => $data['category'],
            'era' => $data['era'],
            'size' => $data['size'],
            'condition' => $data['condition'],
            'description' => $data['description'],
            'image' => $data['image'],
            'seller' => current_user()['name'],
            'stock' => 1,
        ];
        add_product($product);
        flash('success', 'Your piece is listed!');
        header('Location: ' . url('shop.php'));
        exit;
    }
}

$page_title = 'Sell';
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">Become a seller</p>
        <h1>List a piece.</h1>
        <p class="lede">Tell us about the garment. Be honest about condition &mdash; buyers reward sellers who are.</p>
    </div>
</section>

<section class="section">
    <div class="container sell-shell">
        <?php if (!current_user()): ?>
            <div class="empty-state">
                <h3>Log in to list a piece</h3>
                <p>It only takes a minute to create an account.</p>
                <div class="hero-actions" style="justify-content:center">
                    <a href="<?= url('login.php?next=sell.php') ?>" class="btn-primary">Log in</a>
                    <a href="<?= url('register.php') ?>" class="btn-ghost">Create account</a>
                </div>
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <ul class="form-errors"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>

            <form method="post" action="<?= url('sell.php') ?>" class="sell-form" novalidate>
                <div class="field">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= e($data['title']) ?>" placeholder="e.g. 1970s Velvet Blazer" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label>Price (ZAR)</label>
                        <input type="number" name="price" min="1" step="1" value="<?= e($data['price']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="">Choose&hellip;</option>
                            <?php foreach (['Dresses','Jackets','Tops','Bottoms','Accessories','Shoes'] as $c): ?>
                                <option value="<?= $c ?>" <?= $data['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label>Era</label>
                        <select name="era" required>
                            <option value="">Choose&hellip;</option>
                            <?php foreach (['1950s','1960s','1970s','1980s','1990s','2000s'] as $en): ?>
                                <option value="<?= $en ?>" <?= $data['era'] === $en ? 'selected' : '' ?>><?= $en ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Size</label>
                        <input type="text" name="size" value="<?= e($data['size']) ?>" placeholder="e.g. M, 28, 7" required>
                    </div>
                    <div class="field">
                        <label>Condition</label>
                        <select name="condition" required>
                            <option value="">Choose&hellip;</option>
                            <?php foreach (['Excellent','Very Good','Good','Fair'] as $cn): ?>
                                <option value="<?= $cn ?>" <?= $data['condition'] === $cn ? 'selected' : '' ?>><?= $cn ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label>Image URL</label>
                    <input type="url" name="image" value="<?= e($data['image']) ?>" placeholder="https://&hellip;" required>
                    <small class="muted">For the prototype, paste a hosted image URL.</small>
                </div>

                <div class="field">
                    <label>Description</label>
                    <textarea name="description" rows="5" required minlength="20" placeholder="Tell us about the piece. Origin, condition, why someone should love it."><?= e($data['description']) ?></textarea>
                </div>

                <button type="submit" class="btn-primary btn-lg btn-block">Publish listing</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
