<?php
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$name = $email = '';
$role = 'buyer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $role = in_array($_POST['role'] ?? 'buyer', ['buyer', 'seller']) ? $_POST['role'] : 'buyer';

    if (strlen($name) < 2) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'That email does not look right.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (find_user_by_email($email)) $errors[] = 'An account with that email already exists.';

    if (empty($errors)) {
        $user = register_user($name, $email, $password, $role);
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('success', 'Welcome to Pastimes, ' . $user['name'] . '!');
        header('Location: ' . url('dashboard.php'));
        exit;
    }
}

$page_title = 'Create an account';
include __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
    <div class="container auth-shell">
        <div class="auth-card">
            <p class="eyebrow">Join us</p>
            <h1>Create your account</h1>
            <p class="muted">Two minutes. No spam. Promise.</p>

            <?php if (!empty($errors)): ?>
                <ul class="form-errors">
                    <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="<?= url('register.php') ?>" novalidate>
                <div class="field">
                    <label>Full name</label>
                    <input type="text" name="name" value="<?= e($name) ?>" required minlength="2">
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($email) ?>" required>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" required minlength="6">
                    </div>
                    <div class="field">
                        <label>Confirm</label>
                        <input type="password" name="confirm" required minlength="6">
                    </div>
                </div>
                <div class="field">
                    <label>I want to&hellip;</label>
                    <div class="role-pick">
                        <label class="role-option <?= $role === 'buyer' ? 'is-active' : '' ?>">
                            <input type="radio" name="role" value="buyer" <?= $role === 'buyer' ? 'checked' : '' ?>>
                            <strong>Buy</strong>
                            <span>Find vintage I love</span>
                        </label>
                        <label class="role-option <?= $role === 'seller' ? 'is-active' : '' ?>">
                            <input type="radio" name="role" value="seller" <?= $role === 'seller' ? 'checked' : '' ?>>
                            <strong>Sell</strong>
                            <span>List pieces for sale</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn-primary btn-block btn-lg">Create account</button>
            </form>

            <p class="auth-foot">Already a member? <a href="<?= url('login.php') ?>">Log in</a></p>
        </div>

        <div class="auth-art">
            <h2>Worn before. Loved again.</h2>
            <p>Join a community that values character over newness.</p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
