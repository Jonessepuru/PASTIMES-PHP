<?php
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$sent = false;
$data = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $k) $data[$k] = trim($_POST[$k] ?? '');

    if (strlen($data['name']) < 2) $errors[] = 'Please enter your name.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (strlen($data['subject']) < 3) $errors[] = 'Please enter a subject.';
    if (strlen($data['message']) < 10) $errors[] = 'Your message is a little short.';

    if (empty($errors)) {
        $msgs = load_json(__DIR__ . '/data/messages.json');
        $msgs[] = $data + ['date' => date('Y-m-d H:i:s')];
        save_json(__DIR__ . '/data/messages.json', $msgs);
        $sent = true;
        $data = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
    }
}

$page_title = 'Contact';
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">Get in touch</p>
        <h1>Say hello.</h1>
        <p class="lede">Questions, ideas, or a piece you'd love us to find &mdash; we read everything.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info">
            <h3>Visit</h3>
            <p>14 Bree Street<br>Cape Town, 8001<br>South Africa</p>

            <h3>Email</h3>
            <p><a href="mailto:hello@pastimes.co.za">hello@pastimes.co.za</a></p>

            <h3>Hours</h3>
            <p>Tues &ndash; Fri, 10am to 6pm<br>Sat, 9am to 4pm</p>
        </div>

        <div class="contact-form-shell">
            <?php if ($sent): ?>
                <div class="flash flash-success">Thanks &mdash; we'll be in touch within 48 hours.</div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <ul class="form-errors"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>

            <form method="post" action="<?= url('contact.php') ?>" novalidate>
                <div class="field-row">
                    <div class="field">
                        <label>Name</label>
                        <input type="text" name="name" value="<?= e($data['name']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= e($data['email']) ?>" required>
                    </div>
                </div>
                <div class="field">
                    <label>Subject</label>
                    <input type="text" name="subject" value="<?= e($data['subject']) ?>" required>
                </div>
                <div class="field">
                    <label>Message</label>
                    <textarea name="message" rows="6" required minlength="10"><?= e($data['message']) ?></textarea>
                </div>
                <button type="submit" class="btn-primary btn-lg">Send message</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
