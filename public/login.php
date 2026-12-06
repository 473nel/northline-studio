<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

if (current_user() !== null) {
    redirect('index.php');
}

$error  = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $email    = post_string('email', 120);
    $password = (string) ($_POST['password'] ?? '');

    try {
        [$ok, $message] = attempt_login($email, $password);
    } catch (Throwable $e) {
        render_error($e);
    }

    if ($ok) {
        $target = $_SESSION['after_login'] ?? 'index.php';
        unset($_SESSION['after_login']);
        $target = preg_match('/^[a-z0-9_]+\.php$/i', (string) $target) ? $target : 'index.php';
        redirect($target);
    }

    $error = $message;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in &middot; Northline Studio</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-panel">
        <a class="brand-inline" href="login.php">
            <img src="../assets/img/logo.svg" alt="Northline Studio logo" width="36" height="36">
            <span>Northline Studio</span>
        </a>

        <h1 class="h2 mt-4 mb-1">Sign in</h1>
        <p class="text-secondary mb-4">The studio site is private. Enter your account to continue.</p>

        <?php foreach (take_flashes() as $flash): ?>
            <div class="alert alert-<?= e($flash['type'] === 'error' ? 'danger' : $flash['type']) ?>" role="status">
                <?= e($flash['message']) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" class="vstack gap-3">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="form-label" for="email">Email</label>
                <input class="form-control form-control-lg" id="email" name="email" type="email"
                       autocomplete="username" required value="<?= e($email) ?>">
            </div>
            <div>
                <label class="form-label" for="password">Password</label>
                <input class="form-control form-control-lg" id="password" name="password" type="password"
                       autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary btn-lg mt-2" type="submit">Sign in</button>
        </form>

        <div class="demo-box mt-4">
            <p class="mb-1 fw-semibold">Demonstration account</p>
            <p class="mb-0 small">Email <code>demo@northline.studio</code> &middot; password <code>Demo1234!</code></p>
        </div>

        <p class="small text-secondary mt-4 mb-0">
            <a href="mailto:hello@northline.studio">hello@northline.studio</a> &middot; Halifax, Nova Scotia
        </p>
    </section>

    <aside class="login-aside" aria-hidden="true">
        <div class="login-aside__inner">
            <p class="eyebrow">Northline Studio</p>
            <p class="login-quote">A website is a reading experience before it is a design.</p>
            <p class="small text-white-50 mb-0">&copy; <?= date('Y') ?> Northline Studio</p>
        </div>
    </aside>
</main>
</body>
</html>
