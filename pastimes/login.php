<?php
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!$password) {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {
        if (attempt_login($email, $password)) {
            flash('success', 'Welcome back, ' . current_user()['name'] . '!');
            $next = $_GET['next'] ?? 'dashboard.php';
            header('Location: ' . url($next));
            exit;
        }
        $errors[] = 'Those credentials did not match. Please try again.';
    }
}

$page_title = 'Log in';
include __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
    <div class="container auth-shell">
        <div class="auth-card">
            <p class="eyebrow">Welcome back</p>
            <h1>Log in to Pastimes</h1>
            <p class="muted">Pick up where you left off.</p>

            <?php if (!empty($errors)): ?>
                <ul class="form-errors">
                    <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="<?= url('login.php' . (isset($_GET['next']) ? '?next=' . urlencode($_GET['next']) : '')) ?>" novalidate>
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($email) ?>" required>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <button type="submit" class="btn-primary btn-block btn-lg">Log in</button>
            </form>

            <p class="auth-foot">Don't have an account? <a href="<?= url('register.php') ?>">Create one</a></p>
        </div>

        <div class="auth-art">
            <h2>"Every garment is a small inheritance."</h2>
            <p>&mdash; from our manifesto</p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
